from __future__ import annotations

from typing import Any


def list_tools() -> list[dict[str, Any]]:
    return [
        {
            "name": "dataforge.extract_url",
            "description": "Extract structured records from a public URL using a target schema and scraping policy.",
            "inputSchema": {
                "type": "object",
                "properties": {
                    "url": {"type": "string"},
                    "schema": {"type": "object"},
                    "max_pages": {"type": "integer", "default": 1},
                },
                "required": ["url", "schema"],
            },
        },
        {
            "name": "dataforge.map_schema",
            "description": "Map source fields or content to a target schema.",
            "inputSchema": {
                "type": "object",
                "properties": {
                    "content": {"type": "string"},
                    "schema": {"type": "object"},
                },
                "required": ["content", "schema"],
            },
        },
    ]


def call_tool(name: str, arguments: dict[str, Any]) -> dict[str, Any]:
    if name not in {tool["name"] for tool in list_tools()}:
        return {"status": "error", "error": f"Tool {name} is not registered."}

    return {"status": "accepted", "name": name, "arguments": arguments}
