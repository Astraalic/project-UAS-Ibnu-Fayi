$headers = @{"User-Agent" = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36"}
$base = "d:\TugasUAS\crud_uas_251011700507\public\images\wisata"
$urls = @{
    "coral-snorkeling.jpg" = "https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80";
    "lagoon-watersport.jpg" = "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80";
    "beach-camping.jpg" = "https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80";
    "cliff-lighthouse.jpg" = "https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=800&q=80";
}
$allOk = $true
foreach ($file in $urls.Keys) {
    $url = $urls[$file]
    $dest = Join-Path $base $file
    try {
        # Invoke-WebRequest secara default follow redirect (-MaxRedirect default)
        Invoke-WebRequest -Uri $url -OutFile $dest -Headers $headers -TimeoutSec 60 -ErrorAction Stop
        $size = (Get-Item $dest).Length
        if ($size -gt 20480) {
            Write-Host "OK: $file ($size bytes)"
        } else {
            Write-Host "WARN: $file terlalu kecil ($size bytes)"
            $allOk = $false
        }
    } catch {
        Write-Host "FAIL: $file - $($_.Exception.Message)"
        $allOk = $false
    }
}
Write-Host "---DONE---"
if ($allOk) { Write-Host "Semua file berhasil diunduh (>20KB)." } else { Write-Host "Beberapa file gagal atau terlalu kecil." }
Get-ChildItem $base | Select-Object Name, Length | Sort-Object Name
