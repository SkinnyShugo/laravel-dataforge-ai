from __future__ import annotations

from typing import Any

from bs4 import BeautifulSoup


def extract_tables(html: str) -> list[dict[str, Any]]:
    soup = BeautifulSoup(html, "lxml")
    tables: list[dict[str, Any]] = []

    for table in soup.find_all("table"):
        rows = []
        for tr in table.find_all("tr"):
            cells = [cell.get_text(strip=True) for cell in tr.find_all(["th", "td"])]
            if cells:
                rows.append(cells)
        if rows:
            tables.append({"rows": rows})

    return tables
