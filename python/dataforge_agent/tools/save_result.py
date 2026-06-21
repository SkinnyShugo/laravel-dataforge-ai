from __future__ import annotations

import json
from pathlib import Path
from typing import Any


def save_result(path: str, payload: dict[str, Any]) -> dict[str, Any]:
    target = Path(path)
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_text(json.dumps(payload, indent=2), encoding="utf-8")

    return {"status": "success", "path": str(target)}
