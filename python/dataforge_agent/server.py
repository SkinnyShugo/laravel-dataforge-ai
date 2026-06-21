from __future__ import annotations

import os
from typing import Any

from fastapi import FastAPI

from dataforge_agent.agent import run_agent
from dataforge_agent.mcp.tools import call_tool, list_tools
from dataforge_agent.tools.extract_html import extract_records_from_text
from dataforge_agent.tools.scrape_url import scrape_url
from dataforge_hf.mapper import map_schema
from dataforge_hf.predict import chat as cli_chat
from dataforge_hf.predict import embed as cli_embed
from dataforge_hf.schemas import AgentRequest, ChatRequest, EmbedRequest, ExtractRequest, MapRequest

app = FastAPI(title="DataForge AI Agent Runtime")


@app.get("/health")
def health() -> dict[str, Any]:
    return {
        "status": "ok",
        "model_path": os.getenv("DATAFORGE_HF_MODEL_PATH"),
        "task": os.getenv("DATAFORGE_HF_TASK", "text-classification"),
    }


@app.post("/chat")
def chat(request: ChatRequest) -> dict[str, Any]:
    return cli_chat(request.model_dump())


@app.post("/map")
def map_data(request: MapRequest) -> dict[str, Any]:
    return {"status": "success", "data": map_schema(request.messages, request.schema)}


@app.post("/embed")
def embed(request: EmbedRequest) -> dict[str, Any]:
    return cli_embed(request.model_dump())


@app.post("/extract")
def extract(request: ExtractRequest) -> dict[str, Any]:
    content = request.content or ""
    warnings: list[str] = []

    if request.url:
        scraped = scrape_url(request.url, request.policy)
        content = scraped.get("text", "")
        warnings.extend(scraped.get("warnings", []))

    records = extract_records_from_text(content, request.schema)

    return {
        "status": "success",
        "records": records,
        "confidence": 0.65 if records else 0.0,
        "warnings": warnings,
    }


@app.post("/agent/run")
def agent_run(request: AgentRequest) -> dict[str, Any]:
    return run_agent(request.model_dump())


@app.post("/train/start")
def train_start(payload: dict[str, Any]) -> dict[str, Any]:
    return {
        "status": "queued",
        "message": "Use the Laravel dataforge-ai:model:train command for long-running training.",
        "payload": payload,
    }


@app.post("/mcp/tools")
def mcp_tools(payload: dict[str, Any] | None = None) -> dict[str, Any]:
    return {"tools": list_tools()}


@app.post("/mcp/call")
def mcp_call(payload: dict[str, Any]) -> dict[str, Any]:
    return call_tool(payload.get("name", ""), payload.get("arguments", {}))
