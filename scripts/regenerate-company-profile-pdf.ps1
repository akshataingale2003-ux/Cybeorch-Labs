# Regenerate CYBEORCH company profile PDF from live brochure HTML.
# 1) Rebuild transparent logo asset
# 2) Export PDF via Chrome/Edge headless
# 3) Copy to assets/pdf for navbar download

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)
$folderName = Split-Path -Leaf $root

Write-Host "Processing transparent logo..."
python (Join-Path $root "scripts\process-brochure-logo.py")
if ($LASTEXITCODE -ne 0) { throw "Logo processing failed." }

$outDir = Join-Path $root "company-profile\pdf-export"
$assetsPdfDir = Join-Path $root "assets\pdf"
$outFile = Join-Path $outDir "CYBEORCH-Company-Profile.pdf"
$assetsPdf = Join-Path $assetsPdfDir "CYBEORCH-Company-Profile.pdf"

if (-not (Test-Path $outDir)) { New-Item -ItemType Directory -Path $outDir | Out-Null }
if (-not (Test-Path $assetsPdfDir)) { New-Item -ItemType Directory -Path $assetsPdfDir | Out-Null }

$browsers = @(
    "$env:ProgramFiles\Google\Chrome\Application\chrome.exe",
    "${env:ProgramFiles(x86)}\Google\Chrome\Application\chrome.exe",
    "$env:ProgramFiles\Microsoft\Edge\Application\msedge.exe",
    "${env:ProgramFiles(x86)}\Microsoft\Edge\Application\msedge.exe"
)
$browser = $browsers | Where-Object { Test-Path $_ } | Select-Object -First 1
if (-not $browser) { throw "Chrome or Edge required for PDF export." }

$brochureUrl = "http://localhost/$folderName/company-profile.php?export=pdf"
Write-Host "Exporting PDF from: $brochureUrl"

if (Test-Path $outFile) { Remove-Item $outFile -Force }

& $browser `
    --headless=new `
    --disable-gpu `
    --run-all-compositor-stages-before-draw `
    --virtual-time-budget=15000 `
    --print-to-pdf="$outFile" `
    --no-pdf-header-footer `
    $brochureUrl

Start-Sleep -Seconds 4
$attempts = 0
while (-not (Test-Path $outFile) -and $attempts -lt 15) {
    Start-Sleep -Seconds 1
    $attempts++
}

if (-not (Test-Path $outFile)) {
    throw "PDF export failed. Open company-profile.php and print manually."
}

Copy-Item $outFile $assetsPdf -Force

python (Join-Path $root "scripts\strip-blank-pdf-pages.py") $outFile | Out-Host
python (Join-Path $root "scripts\strip-blank-pdf-pages.py") $assetsPdf | Out-Host

$sizeMb = [math]::Round((Get-Item $assetsPdf).Length / 1048576, 2)
Write-Host "PDF regenerated: $assetsPdf"
Write-Host "File size: $sizeMb megabytes"
