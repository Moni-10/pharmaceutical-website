Add-Type -AssemblyName System.Drawing

$sourcePath = Resolve-Path "assets\images\logo.jpeg"
$outputPath = Join-Path (Get-Location) "assets\images\logo-transparent.png"
$source = [System.Drawing.Bitmap]::FromFile($sourcePath)
$format = [System.Drawing.Imaging.PixelFormat]::Format32bppArgb
$output = New-Object System.Drawing.Bitmap -ArgumentList $source.Width, $source.Height, $format

$minX = $source.Width
$minY = $source.Height
$maxX = 0
$maxY = 0

for ($y = 0; $y -lt $source.Height; $y++) {
    for ($x = 0; $x -lt $source.Width; $x++) {
        $c = $source.GetPixel($x, $y)
        $maxChannel = [Math]::Max($c.R, [Math]::Max($c.G, $c.B))
        $greenGlow = ($c.G -gt 28 -and $c.G -gt ($c.R * 1.12))
        $silverText = ($maxChannel -gt 42 -and [Math]::Abs($c.R - $c.G) -lt 36 -and [Math]::Abs($c.G - $c.B) -lt 36)

        if ($maxChannel -lt 55 -and -not $greenGlow) {
            $alpha = 0
        } elseif ($greenGlow -or $silverText -or $maxChannel -gt 58) {
            if (-not $greenGlow -and -not $silverText -and $maxChannel -lt 95) {
                $alpha = 0
            } else {
            $alpha = [Math]::Min(255, [Math]::Max(0, [int](($maxChannel - 18) * 6)))
            }
        } else {
            $alpha = [Math]::Min(180, [Math]::Max(0, [int](($maxChannel - 24) * 4)))
        }

        if ($alpha -gt 8) {
            if ($x -lt $minX) { $minX = $x }
            if ($y -lt $minY) { $minY = $y }
            if ($x -gt $maxX) { $maxX = $x }
            if ($y -gt $maxY) { $maxY = $y }
        }

        $output.SetPixel($x, $y, [System.Drawing.Color]::FromArgb($alpha, $c.R, $c.G, $c.B))
    }
}

$pad = 12
$minX = [Math]::Max(0, $minX - $pad)
$minY = [Math]::Max(0, $minY - $pad)
$maxX = [Math]::Min($source.Width - 1, $maxX + $pad)
$maxY = [Math]::Min($source.Height - 1, $maxY + $pad)

$cropRect = New-Object System.Drawing.Rectangle -ArgumentList $minX, $minY, ($maxX - $minX + 1), ($maxY - $minY + 1)
$cropped = $output.Clone($cropRect, $format)
$cropped.Save($outputPath, [System.Drawing.Imaging.ImageFormat]::Png)

$source.Dispose()
$output.Dispose()
$cropped.Dispose()

Write-Output "Created $outputPath"
