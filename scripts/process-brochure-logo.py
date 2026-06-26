#!/usr/bin/env python3
"""Remove black backdrop from CYBEORCH owl logo; keep owl artwork intact."""

from __future__ import annotations

from collections import deque
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parents[1]
ORIGINAL = Path(
    r"C:\Users\abhij\.cursor\projects\c-xampp-htdocs-cybeorch-final-project-19-6-2026\assets"
    r"\c__Users_abhij_AppData_Roaming_Cursor_User_workspaceStorage_a8ad67d7103179d4b89dc2016f665a8f_images"
    r"_logo-bc0bd513-d959-420b-8880-af2e87d84d25.png"
)
OUTPUTS = [
    ROOT / "assets" / "brochure" / "logo" / "cybeorch-logo.png",
    ROOT / "company-profile" / "assets" / "logo" / "cybeorch-logo.png",
]
PADDING = 8


def is_backdrop(r: int, g: int, b: int, threshold: int = 52) -> bool:
    mx = max(r, g, b)
    if mx > threshold:
        return False
    # Keep warm gold / bronze owl tones (not neutral black backdrop).
    if r > 68 and r > g + 4:
        return False
    if r > 50 and g > 32 and (r - b) > 10:
        return False
    return True


def remove_backdrop(src: Path) -> Image.Image:
    img = Image.open(src).convert("RGBA")
    w, h = img.size
    px = img.load()

    backdrop = [[False] * w for _ in range(h)]
    q: deque[tuple[int, int]] = deque()

    def seed(x: int, y: int) -> None:
        if not backdrop[x][y] and is_backdrop(*px[x, y][:3]):
            backdrop[x][y] = True
            q.append((x, y))

    for x in range(w):
        seed(x, 0)
        seed(x, h - 1)
    for y in range(h):
        seed(0, y)
        seed(w - 1, y)

    while q:
        x, y = q.popleft()
        for dx, dy in ((1, 0), (-1, 0), (0, 1), (0, -1)):
            nx, ny = x + dx, y + dy
            if 0 <= nx < w and 0 <= ny < h and not backdrop[nx][ny]:
                if is_backdrop(*px[nx, ny][:3]):
                    backdrop[nx][ny] = True
                    q.append((nx, ny))

    out = Image.new("RGBA", (w, h))
    opx = out.load()
    neighbors = (
        (1, 0), (-1, 0), (0, 1), (0, -1),
        (1, 1), (-1, 1), (1, -1), (-1, -1),
    )

    for y in range(h):
        for x in range(w):
            r, g, b, _a = px[x, y]
            if backdrop[x][y]:
                opx[x, y] = (0, 0, 0, 0)
                continue

            touches_backdrop = any(
                0 <= x + dx < w and 0 <= y + dy < h and backdrop[x + dx][y + dy]
                for dx, dy in neighbors
            )
            if touches_backdrop and max(r, g, b) <= 82 and (r + g + b) / 3 <= 60:
                alpha = max(0, min(255, int((max(r, g, b) - 16) * 6)))
                opx[x, y] = (r, g, b, alpha)
            else:
                opx[x, y] = (r, g, b, 255)

    bbox = out.getbbox()
    if bbox:
        left = max(0, bbox[0] - PADDING)
        top = max(0, bbox[1] - PADDING)
        right = min(w, bbox[2] + PADDING)
        bottom = min(h, bbox[3] + PADDING)
        out = out.crop((left, top, right, bottom))

    return out


def main() -> None:
    src = ORIGINAL if ORIGINAL.is_file() else OUTPUTS[0]
    if not src.is_file():
        raise SystemExit(f"Logo source not found: {src}")

    logo = remove_backdrop(src)
    for dest in OUTPUTS:
        dest.parent.mkdir(parents=True, exist_ok=True)
        logo.save(dest, "PNG", optimize=True)
        print(f"Saved {dest} ({dest.stat().st_size} bytes)")


if __name__ == "__main__":
    main()
