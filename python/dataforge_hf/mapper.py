from __future__ import annotations

import re
from difflib import SequenceMatcher
from typing import Any


def normalize_name(value: str) -> str:
    return re.sub(r"[^a-z0-9]+", "_", value.lower()).strip("_")


def target_fields(schema: dict[str, Any] | list[Any]) -> list[str]:
    if isinstance(schema, list):
        return [str(item) for item in schema]

    if "properties" in schema and isinstance(schema["properties"], dict):
        return list(schema["properties"].keys())

    return list(schema.keys())


def source_columns_from_messages(messages: list[dict[str, Any]]) -> list[str]:
    text = "\n".join(str(message.get("content", "")) for message in messages)
    quoted = re.findall(r'"([^"]+)"\s*:', text)
    bracketed = re.findall(r"\[([^\]]+)\]", text)
    columns: list[str] = []

    for item in quoted:
        if item not in columns and len(item) <= 80:
            columns.append(item)

    for group in bracketed:
        for item in group.split(","):
            value = item.strip().strip('"').strip("'")
            if value and value not in columns and len(value) <= 80:
                columns.append(value)

    return columns[:100]


def transformation_for(source: str, target: str) -> str | None:
    combined = f"{source} {target}".lower()

    if any(token in combined for token in ["price", "revenue", "sales", "amount", "total", "currency"]):
        return "currency_to_decimal"

    if any(token in combined for token in ["phone", "cell", "mobile", "tel"]):
        return "normalize_phone"

    if any(token in combined for token in ["date", "dob", "created_at"]):
        return "normalize_date"

    return "trim"


def score(source: str, target: str) -> float:
    source_norm = normalize_name(source)
    target_norm = normalize_name(target)

    synonyms = {
        "name": ["client_name", "customer_name", "business_name", "company_name", "full_name"],
        "phone": ["cell_no", "cell_number", "mobile", "telephone", "tel", "contact_number"],
        "email": ["email_address", "mail"],
        "monthly_revenue": ["sales_total", "turnover", "revenue", "amount", "total_sales"],
        "website": ["url", "site", "web"],
        "province": ["state", "region"],
    }

    if source_norm == target_norm:
        return 0.99

    if source_norm in synonyms.get(target_norm, []) or target_norm in synonyms.get(source_norm, []):
        return 0.94

    if any(part and part in source_norm for part in target_norm.split("_")):
        return 0.82

    return round(SequenceMatcher(None, source_norm, target_norm).ratio(), 2)


def map_schema(messages: list[dict[str, Any]], schema: dict[str, Any] | list[Any]) -> dict[str, Any]:
    columns = source_columns_from_messages(messages)
    fields = target_fields(schema)
    mappings: list[dict[str, Any]] = []
    used_columns: set[str] = set()

    for field in fields:
        candidates = sorted(
            ((score(column, field), column) for column in columns if column not in used_columns),
            reverse=True,
        )

        if not candidates:
            continue

        confidence, column = candidates[0]

        if confidence < 0.35:
            continue

        used_columns.add(column)
        mappings.append(
            {
                "source_column": column,
                "target_field": field,
                "confidence": float(max(min(confidence, 0.99), 0.35)),
                "method": "huggingface-heuristic",
                "transformation": transformation_for(column, field),
                "nullable": "required" not in str(schema.get(field, "") if isinstance(schema, dict) else "").lower(),
                "notes": "Matched by local Hugging Face runtime heuristic.",
            }
        )

    missing = [field for field in fields if field not in {mapping["target_field"] for mapping in mappings}]

    return {
        "mappings": mappings,
        "unmapped_columns": [column for column in columns if column not in used_columns],
        "missing_required_fields": missing,
        "warnings": [],
    }
