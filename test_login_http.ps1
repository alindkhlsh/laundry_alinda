$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$loginPage = Invoke-WebRequest -Uri "http://127.0.0.1:8000/login" -WebSession $session
$token = if ($loginPage.Content -match 'name="_token"\s+value="([^"]+)"') { $matches[1] } else { "" }

$body = @{
    _token = $token
    login = "admin"
    password = "admin123"
}

$loginRes = Invoke-WebRequest -Uri "http://127.0.0.1:8000/login" -Method Post -Body $body -WebSession $session -MaximumRedirection 0 -ErrorAction SilentlyContinue

Write-Host "Status: " $loginRes.StatusCode
Write-Host "Redirect: " $loginRes.Headers.Location
