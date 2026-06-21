from __future__ import annotations

from typing import Any
from urllib.parse import urlparse

import httpx
from bs4 import BeautifulSoup


def scrape_url(url: str, policy: dict[str, Any] | None = None) -> dict[str, Any]:
    policy = policy or {}
    parsed = urlparse(url)

    if parsed.scheme not in {"http", "https"}:
        return {"status": "blocked", "warnings": ["Only HTTP and HTTPS URLs are supported."], "text": "", "html": ""}

    allowed_domains = policy.get("allowed_domains") or []
    blocked_domains = policy.get("blocked_domains") or []

    if allowed_domains and parsed.netloc not in allowed_domains:
        return {"status": "blocked", "warnings": ["Domain is not allowlisted."], "text": "", "html": ""}

    if parsed.netloc in blocked_domains:
        return {"status": "blocked", "warnings": ["Domain is blocked."], "text": "", "html": ""}

    response = httpx.get(
        url,
        timeout=30,
        follow_redirects=True,
        headers={"User-Agent": policy.get("user_agent") or "DataForgeAI/1.0 compliant data extraction bot"},
    )
    response.raise_for_status()

    max_bytes = int(policy.get("max_response_bytes") or 500000)
    html = response.text[:max_bytes]
    soup = BeautifulSoup(html, "lxml")

    for tag in soup(["script", "style", "noscript"]):
        tag.decompose()

    return {
        "status": "success",
        "url": str(response.url),
        "title": soup.title.string if soup.title else None,
        "text": soup.get_text(separator="\n", strip=True),
        "html": html,
        "warnings": [],
    }
