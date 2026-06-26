# CYBEORCH LABS — Company Profile Brochure

Premium 23-page A4 corporate company profile for **CYBEORCH LABS**, built as editable HTML/CSS with print-ready PDF export.

## Folder Structure

```
company-profile/
├── index.html              # Main brochure (23 pages)
├── css/
│   └── style.css           # Layout, typography, print styles
├── assets/
│   ├── logo/
│   │   └── cybeorch-logo.png
│   └── images/             # Section photography (royalty-free)
├── pdf-export/
│   └── CYBEORCH-Company-Profile.pdf   # Generated export (after running script)
├── export-pdf.ps1          # Automated PDF export (Chrome/Edge)
└── README.md
```

## Preview Locally

Open in a browser:

- **XAMPP:** `http://localhost/cybeorch_final_project_19-6-2026/company-profile/`
- **Direct file:** open `index.html` in Chrome or Edge

Use the top **Export to PDF (Print)** button, or press `Ctrl+P`.

## Export to PDF (Recommended)

### Option A — Browser Print (Manual)

1. Open `index.html` in **Google Chrome** or **Microsoft Edge**
2. Click **Export to PDF (Print)** or press `Ctrl+P`
3. Set:
   - **Destination:** Save as PDF
   - **Paper size:** A4
   - **Margins:** None
   - **Background graphics:** ON (required for dark pages and gold accents)
4. Save as `CYBEORCH-Company-Profile.pdf`

### Option B — Automated Script (Windows)

From PowerShell in this folder:

```powershell
.\export-pdf.ps1
```

Output: `pdf-export/CYBEORCH-Company-Profile.pdf`

Requires Chrome or Edge installed at a standard path.

### Option C — Chrome Headless (Manual Command)

```powershell
& "C:\Program Files\Google\Chrome\Application\chrome.exe" `
  --headless=new `
  --disable-gpu `
  --print-to-pdf="pdf-export/CYBEORCH-Company-Profile.pdf" `
  --no-pdf-header-footer `
  "file:///C:/xampp/htdocs/cybeorch_final_project_19-6-2026/company-profile/index.html"
```

Adjust the file path if your project location differs.

## Editing Content

| What to edit | Where |
|---|---|
| Page copy | `index.html` — each `<section class="brochure-page">` is one page |
| Colors, fonts, spacing | `css/style.css` — `:root` variables at top |
| Logo | Replace `assets/logo/cybeorch-logo.png` |
| Section photos | Replace files in `assets/images/` (keep filenames or update `src` in HTML) |
| Team photos | Update page 21 — swap placeholder avatars with `<img>` tags |
| Founder photo | Replace `assets/images/founder.jpg` |

## Design System

- **Primary:** Black / Charcoal / Deep Graphite
- **Accent:** Metallic Gold (`#c9a227`, `#d4af37`)
- **Base:** White / Off-white
- **Display font:** Cormorant Garamond (headings)
- **Body font:** Inter
- **Page size:** A4 (210mm × 297mm)

## Page Index

| Page | Section |
|------|---------|
| 01 | Cover |
| 02 | Company Introduction |
| 03 | Mission / Vision / Core Values |
| 04 | Our Team Overview |
| 05 | Our Expertise |
| 06 | CYBEORCH LABS |
| 07 | CYBEORCH ACADEMY |
| 08 | CYBEORCH STUDIO |
| 09 | CYBEORCH CONSULTING |
| 10 | Cybersecurity |
| 11 | Web Development |
| 12 | Cloud Solutions |
| 13 | AI Automation |
| 14 | Training & Internship |
| 15 | Blockchain Solutions |
| 16 | What We Do |
| 17 | Internship & Talent Development |
| 18 | Freelance & Project Collaboration |
| 19 | Why Choose CYBEORCH |
| 20 | About the Founder |
| 21 | Our Team |
| 22 | Recognition & Trust |
| 23 | Contact |

## Notes

- All images are stored locally for offline PDF export.
- Print CSS uses `@page { size: A4; margin: 0; }` and `page-break-after: always` per page.
- Enable **Background graphics** when printing — dark cover, contact, and service pages rely on it.
