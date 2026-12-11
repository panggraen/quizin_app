param(
    [string]$DeviceId
)

$ErrorActionPreference = 'Stop'

$wifiConfigurations = @(
    Get-NetIPConfiguration | Where-Object {
        $_.NetAdapter.Status -eq 'Up' -and
        $_.InterfaceAlias -match '(?i)(wi-?fi|wlan|wireless)' -and
        $_.IPv4DefaultGateway
    }
)

$wifiAddresses = @(
    $wifiConfigurations |
        ForEach-Object { $_.IPv4Address } |
        Where-Object { $_.IPAddress -and $_.IPAddress -notlike '169.254.*' } |
        Select-Object -ExpandProperty IPAddress -Unique
)

if ($wifiAddresses.Count -ne 1) {
    throw 'Could not determine one Wi-Fi IPv4 address. Check Get-NetIPConfiguration and try again.'
}

$apiBaseUrl = "http://$($wifiAddresses[0]):8000/api"
Write-Host "Using API: $apiBaseUrl"

Push-Location (Split-Path -Parent $PSScriptRoot)
try {
    if ([string]::IsNullOrWhiteSpace($DeviceId)) {
        $deviceJson = & flutter devices --machine | Out-String
        if ($LASTEXITCODE -ne 0) {
            throw 'Could not list Flutter devices.'
        }

        $allDevices = ConvertFrom-Json -InputObject $deviceJson
        $androidDevices = @(
            $allDevices |
                Where-Object { $_.isSupported -and $_.targetPlatform -like 'android-*' }
        )

        if ($androidDevices.Count -eq 0) {
            throw 'No Android device is connected. Reconnect the phone with USB debugging enabled.'
        }
        if ($androidDevices.Count -gt 1) {
            $deviceIds = ($androidDevices | ForEach-Object { $_.id }) -join ', '
            throw "More than one Android device is connected. Specify one with -DeviceId: $deviceIds"
        }

        $DeviceId = $androidDevices[0].id
    }

    & flutter run -d $DeviceId "--dart-define=API_BASE_URL=$apiBaseUrl"
    $flutterExitCode = $LASTEXITCODE
}
finally {
    Pop-Location
}

exit $flutterExitCode
