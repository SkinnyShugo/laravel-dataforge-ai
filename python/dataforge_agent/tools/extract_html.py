from __future__ import annotations

import re
from typing import Any


def extract_records_from_text(text: str, schema: dict[str, Any]) -> list[dict[str, Any]]:
    fields = list(schema.get("properties", schema).keys()) if isinstance(schema, dict) else []
    emails = re.findall(r"[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}", text, flags=re.I)
    phones = re.findall(r"(?<!\d)(?:\+?\d[\d\s().-]{7,}\d)(?!\d)", text)
    urls = re.findall(r"https?://[^\s)]+", text)
    lines = [line.strip() for line in text.splitlines() if line.strip()]

    record: dict[str, Any] = {}

    for field in fields:
        lowered = field.lower()

        if "email" in lowered and emails:
            record[field] = emails[0]
        elif any(token in lowered for token in ["phone", "cell", "tel"]) and phones:
            record[field] = phones[0]
        elif any(token in lowered for token in ["website", "url"]) and urls:
            record[field] = urls[0]
        elif any(token in lowered for token in ["name", "company", "business"]) and lines:
            record[field] = lines[0]
        elif any(token in lowered for token in ["description", "summary"]) and lines:
            record[field] = " ".join(lines[:5])[:1000]
        else:
            record[field] = None

    return [record] if record else []
