Add-Type -AssemblyName System.Drawing
Add-Type -AssemblyName PresentationCore
Add-Type -AssemblyName WindowsBase

$sourcePath = Resolve-Path "images\logo-bg.png"
$outputPath = Join-Path (Get-Location) "assets\images\logo-animated.gif"
$source = [System.Drawing.Image]::FromFile($sourcePath)

$width = 520
$height = 374
$frames = 48
$encoder = [System.Windows.Media.Imaging.GifBitmapEncoder]::new()
$pixelFormat = [System.Drawing.Imaging.PixelFormat]::Format32bppArgb

for ($i = 0; $i -lt $frames; $i++) {
    $phase = (2 * [Math]::PI * $i) / $frames
    $angle = ($i * 360 / $frames) % 360
    $sway = [Math]::Sin($phase) * 3.8
    $scale = 1 + ([Math]::Sin($phase * 2) * .012)

    $bitmap = New-Object System.Drawing.Bitmap -ArgumentList $width, $height, $pixelFormat
    $graphics = [System.Drawing.Graphics]::FromImage($bitmap)
    $graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $graphics.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $graphics.Clear([System.Drawing.Color]::Transparent)

    $centerX = $width / 2
    $centerY = $height / 2
    $ringRect = [System.Drawing.RectangleF]::new(47, 22, 422, 310)

    $glowPen = [System.Drawing.Pen]::new([System.Drawing.Color]::FromArgb(54, 132, 214, 43), 18)
    $glowPen.StartCap = [System.Drawing.Drawing2D.LineCap]::Round
    $glowPen.EndCap = [System.Drawing.Drawing2D.LineCap]::Round
    $graphics.DrawArc($glowPen, $ringRect, $angle, 96)

    $arcPen = [System.Drawing.Pen]::new([System.Drawing.Color]::FromArgb(220, 132, 214, 43), 8)
    $arcPen.StartCap = [System.Drawing.Drawing2D.LineCap]::Round
    $arcPen.EndCap = [System.Drawing.Drawing2D.LineCap]::Round
    $graphics.DrawArc($arcPen, $ringRect, $angle + 8, 78)

    $sparkBrush = [System.Drawing.SolidBrush]::new([System.Drawing.Color]::FromArgb(235, 244, 198, 0))
    $sparkX = $centerX + [Math]::Cos(($angle + 8) * [Math]::PI / 180) * 209
    $sparkY = $centerY + [Math]::Sin(($angle + 8) * [Math]::PI / 180) * 154
    $graphics.FillEllipse($sparkBrush, [float]($sparkX - 5), [float]($sparkY - 5), 10, 10)

    $graphics.TranslateTransform([float]$centerX, [float]$centerY)
    $graphics.RotateTransform([float]$sway)
    $graphics.ScaleTransform([float]$scale, [float]$scale)
    $drawWidth = 446
    $drawHeight = 321
    $graphics.DrawImage($source, [System.Drawing.RectangleF]::new(-223, -160, $drawWidth, $drawHeight))
    $graphics.ResetTransform()

    $stream = [System.IO.MemoryStream]::new()
    $bitmap.Save($stream, [System.Drawing.Imaging.ImageFormat]::Png)
    $stream.Position = 0
    $frame = [System.Windows.Media.Imaging.BitmapFrame]::Create($stream, [System.Windows.Media.Imaging.BitmapCreateOptions]::PreservePixelFormat, [System.Windows.Media.Imaging.BitmapCacheOption]::OnLoad)
    $encoder.Frames.Add($frame)

    $stream.Dispose()
    $graphics.Dispose()
    $bitmap.Dispose()
    $glowPen.Dispose()
    $arcPen.Dispose()
    $sparkBrush.Dispose()
}

$fileStream = [System.IO.File]::Open($outputPath, [System.IO.FileMode]::Create)
$encoder.Save($fileStream)
$fileStream.Dispose()
$source.Dispose()

Write-Output "Created $outputPath"
