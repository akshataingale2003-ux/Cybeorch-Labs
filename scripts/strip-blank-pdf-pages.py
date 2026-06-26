#!/usr/bin/env python3
"""Remove empty pages from exported company profile PDF."""

from __future__ import annotations

import sys
from pathlib import Path

from pypdf import PdfReader, PdfWriter


def page_has_content(page) -> bool:
    text = (page.extract_text() or "").strip()
    if len(text) >= 12:
        return True

    # Keep pages that still contain rendered objects even if text extraction is empty.
    content = page.get_contents()
    if content is None:
        return False
    raw = content.get_data() if hasattr(content, "get_data") else content
    if isinstance(raw, list):
        raw = b"".join(item.get_data() for item in raw if hasattr(item, "get_data"))
    return isinstance(raw, (bytes, bytearray)) and len(raw) > 800


def strip_blank_pages(pdf_path: Path) -> int:
    reader = PdfReader(str(pdf_path))
    writer = PdfWriter()
    removed = 0

    for page in reader.pages:
        if page_has_content(page):
            writer.add_page(page)
        else:
            removed += 1

    if removed:
        with pdf_path.open("wb") as fh:
            writer.write(fh)

    return removed


def main() -> None:
    if len(sys.argv) < 2:
        raise SystemExit("Usage: strip-blank-pdf-pages.py <pdf-path>")

    pdf_path = Path(sys.argv[1])
    if not pdf_path.is_file():
        raise SystemExit(f"PDF not found: {pdf_path}")

    removed = strip_blank_pages(pdf_path)
    print(f"Removed {removed} blank page(s) from {pdf_path}")


if __name__ == "__main__":
    main()
