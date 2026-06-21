import argparse
import json
import os
import sys
from pathlib import Path

from dataforge_hf.mapper import map_schema


def load_payload() -> dict:
    raw = sys.stdin.read()
    return json.loads(raw) if raw.strip() else {}


def run_model(text: str) -> object:
    model_path = os.getenv("DATAFORGE_HF_MODEL_PATH", "")
    task = os.getenv("DATAFORGE_HF_TASK", "text-classification")

    if model_path and Path(model_path).exists():
        from transformers import pipeline

        return pipeline(task=task, model=model_path)(text)

    return [{"label": "unconfigured", "score": 0.0}]


def chat(payload: dict) -> dict:
    text = "\n".join(str(message.get("content", "")) for message in payload.get("messages", []))

    return {"status": "success", "result": run_model(text)}


def map_data(payload: dict) -> dict:
    return {"status": "success", "data": map_schema(payload.get("messages", []), payload.get("schema", {}))}


def embed(payload: dict) -> dict:
    value = payload.get("input", "")
    items = value if isinstance(value, list) else [value]
    model_name = os.getenv("DATAFORGE_HF_EMBEDDING_MODEL", "sentence-transformers/all-MiniLM-L6-v2")

    try:
        from sentence_transformers import SentenceTransformer

        model = SentenceTransformer(model_name)
        vectors = model.encode(items).tolist()
    except Exception:
        vectors = [[float(len(str(item))), 0.0, 0.0] for item in items]

    return {"status": "success", "embeddings": vectors}


def extract(payload: dict) -> dict:
    from dataforge_agent.tools.extract_html import extract_records_from_text
    from dataforge_agent.tools.scrape_url import scrape_url

    content = payload.get("content") or ""
    warnings = []

    if payload.get("url"):
        scraped = scrape_url(payload["url"], payload.get("policy") or {})
        content = scraped.get("text", "")
        warnings.extend(scraped.get("warnings", []))

    return {
        "status": "success",
        "records": extract_records_from_text(content, payload.get("schema") or {}),
        "warnings": warnings,
    }


def agent_run(payload: dict) -> dict:
    from dataforge_agent.agent import run_agent

    return run_agent(payload)


def mcp_tools(_payload: dict) -> dict:
    from dataforge_agent.mcp.tools import list_tools

    return {"tools": list_tools()}


def mcp_call(payload: dict) -> dict:
    from dataforge_agent.mcp.tools import call_tool

    return call_tool(payload.get("name", ""), payload.get("arguments", {}))


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--endpoint", required=True)
    args = parser.parse_args()
    payload = load_payload()

    routes = {
        "chat": chat,
        "map": map_data,
        "embed": embed,
        "extract": extract,
        "agent/run": agent_run,
        "mcp/tools": mcp_tools,
        "mcp/call": mcp_call,
    }

    route = routes.get(args.endpoint)
    if not route:
        print(json.dumps({"status": "error", "error": f"Unknown endpoint {args.endpoint}"}))
        sys.exit(1)

    print(json.dumps(route(payload)))


if __name__ == "__main__":
    main()
