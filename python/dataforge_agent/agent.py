from __future__ import annotations

from typing import Any

from dataforge_agent.tools.extract_html import extract_records_from_text
from dataforge_agent.tools.scrape_url import scrape_url
from dataforge_hf.mapper import map_schema


def run_agent(payload: dict[str, Any]) -> dict[str, Any]:
    steps: list[dict[str, Any]] = []
    content = payload.get("content") or ""
    schema = payload.get("schema") or {}

    if payload.get("url"):
        scraped = scrape_url(payload["url"], payload.get("policy") or {})
        steps.append({"tool": "scrape_url", "status": scraped.get("status", "success")})
        content = scraped.get("text", "")

    records = extract_records_from_text(content, schema)
    steps.append({"tool": "extract_html", "records": len(records)})

    mapping = map_schema(
        [{"role": "user", "content": content[:12000]}],
        schema,
    )
    steps.append({"tool": "map_schema", "mappings": len(mapping.get("mappings", []))})

    return {
        "status": "success",
        "steps": steps,
        "result": {
            "records": records,
            "mapping": mapping,
        },
    }
