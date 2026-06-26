# CYBEORCH Company Profile - PDF Export Script
# Prefer: scripts/regenerate-company-profile-pdf.ps1 (logo + PDF + assets/pdf copy)

$ErrorActionPreference = "Stop"
$regen = Join-Path (Split-Path -Parent $MyInvocation.MyCommand.Path) "..\scripts\regenerate-company-profile-pdf.ps1"
& $regen
