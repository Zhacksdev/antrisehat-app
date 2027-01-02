param($Timer)

$wib = [System.TimeZoneInfo]::ConvertTimeBySystemTimeZoneId((Get-Date).ToUniversalTime(), 'SE Asia Standard Time')
Write-Host "=== Reset antrean harian dipicu timer: $($wib.ToString('yyyy-MM-dd HH:mm:ss')) WIB ==="

$headers = @{ "X-Reset-Token" = $env:RESET_TOKEN }
try {
    $resp = Invoke-RestMethod -Method Post -Uri $env:RESET_URL -Headers $headers -TimeoutSec 120
    Write-Host "Status : $($resp.status)"
    Write-Host "Hasil  : $($resp.output)"
} catch {
    Write-Error "Reset antrean gagal: $($_.Exception.Message)"
    throw
}
