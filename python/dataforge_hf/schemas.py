from typing import Any

from pydantic import BaseModel, Field


class ChatRequest(BaseModel):
    messages: list[dict[str, Any]]
    options: dict[str, Any] = Field(default_factory=dict)


class MapRequest(ChatRequest):
    schema: dict[str, Any] | list[Any] = Field(default_factory=dict)


class EmbedRequest(BaseModel):
    input: str | list[str]
    options: dict[str, Any] = Field(default_factory=dict)


class ExtractRequest(BaseModel):
    source_type: str = "text"
    content: str | None = None
    url: str | None = None
    schema: dict[str, Any]
    policy: dict[str, Any] = Field(default_factory=dict)
    options: dict[str, Any] = Field(default_factory=dict)


class AgentRequest(BaseModel):
    task: str
    url: str | None = None
    content: str | None = None
    schema: dict[str, Any] = Field(default_factory=dict)
    policy: dict[str, Any] = Field(default_factory=dict)
    options: dict[str, Any] = Field(default_factory=dict)
