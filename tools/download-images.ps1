# Downloads the photos from the current live site into assets/images.
# Run once from the project folder:
#   powershell -ExecutionPolicy Bypass -File tools\download-images.ps1
# Existing files are skipped, so it is safe to run again.

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$list = Join-Path $PSScriptRoot 'images.txt'
$base = 'https://ranthamborenaturecamp.com/wp-content/uploads/'
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

Add-Type -AssemblyName System.Drawing

$ok = 0; $skipped = 0; $failed = @()
foreach ($line in Get-Content $list) {
    if ($line -match '^\s*#' -or $line.Trim() -eq '') { continue }
    $parts = $line.Split('|') | ForEach-Object { $_.Trim() }
    $dest = Join-Path $root ('assets\images\' + $parts[0].Replace('/', '\'))
    if (Test-Path $dest) { $skipped++; continue }
    New-Item -ItemType Directory -Force -Path (Split-Path $dest) | Out-Null
    $tmp = "$dest.download"
    try {
        Invoke-WebRequest -Uri ($base + $parts[1]) -OutFile $tmp -UseBasicParsing
        # Save everything except the logo as a JPEG no wider than 1600px
        if ($parts[0] -like '*.png') {
            Move-Item $tmp $dest -Force
        } else {
            $img = [System.Drawing.Image]::FromFile($tmp)
            $w = [Math]::Min(1600, $img.Width); $h = [int]($img.Height * $w / $img.Width)
            $bmp = New-Object System.Drawing.Bitmap $w, $h
            $g = [System.Drawing.Graphics]::FromImage($bmp)
            $g.InterpolationMode = 'HighQualityBicubic'
            $g.DrawImage($img, 0, 0, $w, $h)
            $codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
            $params = New-Object System.Drawing.Imaging.EncoderParameters 1
            $params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter ([System.Drawing.Imaging.Encoder]::Quality, [long]80)
            $bmp.Save($dest, $codec, $params)
            $g.Dispose(); $bmp.Dispose(); $img.Dispose()
            Remove-Item $tmp -Force
        }
        $ok++
        Write-Host "Saved $($parts[0])"
    } catch {
        if (Test-Path $tmp) { Remove-Item $tmp -Force -ErrorAction SilentlyContinue }
        $failed += $parts[0]
        Write-Warning "Could not get $($parts[0]): $($_.Exception.Message)"
    }
}
Write-Host ""
Write-Host "Downloaded $ok, already had $skipped, failed $($failed.Count)."
if ($failed.Count) { Write-Host "Failed: $($failed -join ', ')" }
