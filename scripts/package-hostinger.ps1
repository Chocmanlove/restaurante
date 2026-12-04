param(
    [string] $ZipFileName = "restaurante-hostinger-produccion.zip"
)

$ErrorActionPreference = "Stop"

$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path
$backendRoot = Join-Path $repoRoot "backend"
$backendPublicRoot = Join-Path $backendRoot "public"
$exportRoot = Join-Path $repoRoot "frontend\out"
$distRoot = Join-Path $repoRoot "dist"
if ([System.IO.Path]::GetFileName($ZipFileName) -ne $ZipFileName `
    -or $ZipFileName -notmatch '^[A-Za-z0-9._-]+\.zip$') {
    throw "ZipFileName debe ser un nombre de archivo .zip, sin directorios."
}
$zipPath = Join-Path $distRoot $ZipFileName
$deploymentEnvPath = Join-Path $backendRoot ".env.hostinger"

function Get-EnvValue([string] $content, [string] $name) {
    $match = [regex]::Match($content, "(?m)^$([regex]::Escape($name))=(.*)$")
    if (-not $match.Success) {
        return ""
    }

    return $match.Groups[1].Value.Trim().Trim('"').Trim("'")
}

function Set-EnvValue([string] $content, [string] $name, [string] $value) {
    $pattern = "(?m)^$([regex]::Escape($name))=.*$"
    if ([regex]::IsMatch($content, $pattern)) {
        return [regex]::Replace($content, $pattern, "$name=$value", 1)
    }

    return $content.TrimEnd() + [Environment]::NewLine + "$name=$value" + [Environment]::NewLine
}

if (-not (Test-Path (Join-Path $exportRoot "index.html"))) {
    throw "No existe frontend/out/index.html. La exportacion estatica debe completarse antes de empaquetar."
}
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    throw "Composer no esta disponible en este equipo; se necesita para incluir vendor/ en el ZIP."
}
if (-not (Test-Path $deploymentEnvPath)) {
    throw "Falta backend/.env.hostinger. Configura ahi la conexion MySQL antes de empaquetar."
}

$stagingRoot = Join-Path $env:TEMP "restaurante-hostinger-$([guid]::NewGuid().ToString('N'))"
New-Item -ItemType Directory -Path $stagingRoot | Out-Null
$laravelRoot = Join-Path $stagingRoot "laravel"
$publicHtmlRoot = Join-Path $stagingRoot "public_html"
New-Item -ItemType Directory -Path $laravelRoot | Out-Null
New-Item -ItemType Directory -Path $publicHtmlRoot | Out-Null

try {
    New-Item -ItemType Directory -Path $distRoot -Force | Out-Null

    Get-ChildItem $backendRoot -Recurse -File -Force | ForEach-Object {
        $relative = $_.FullName.Substring($backendRoot.Length).TrimStart([char]92, [char]47)
        $parts = $relative -split '[\\/]'
        $isSafeTemplate = $relative -eq ".env.hostinger.example"
        $isEnvironmentFile = $relative -match '(^|[\\/])\.env($|\.)'
        $hasExcludedDirectory = @($parts | Where-Object {
            $_ -in @(".git", "node_modules", ".next", "out", "tests")
        }).Count -gt 0
        $isRuntimeFile = $_.Extension -eq ".log" `
            -or $_.Name -eq "auth.json" `
            -or $relative -match '(^|[\\/])storage[\\/]logs([\\/]|$)' `
            -or ($relative -match '(^|[\\/])storage[\\/]app[\\/]public([\\/]|$)' -and $_.Name -ne ".gitignore") `
            -or $relative -match '(^|[\\/])public[\\/]storage([\\/]|$)' `
            -or $relative -match 'database[\\/].*\.sqlite$'

        if (($isEnvironmentFile -and -not $isSafeTemplate) -or $hasExcludedDirectory -or $isRuntimeFile) {
            return
        }

        $destination = Join-Path $laravelRoot $relative
        New-Item -ItemType Directory -Path (Split-Path $destination) -Force | Out-Null
        Copy-Item -LiteralPath $_.FullName -Destination $destination
    }

    $seedImagesRoot = Join-Path $backendRoot "database\seeders\imagenes"
    $storageImagesRoot = Join-Path $laravelRoot "storage\app\public\imagenes"
    $seedImages = @(
        Get-ChildItem -LiteralPath $seedImagesRoot -File -Force |
            Where-Object { $_.Extension -match '^\.(jpg|jpeg|png|webp)$' }
    )
    if ($seedImages.Count -eq 0 -or -not ($seedImages.Name -contains "portada.jpg")) {
        throw "Faltan las imagenes base del seeder o portada.jpg."
    }

    New-Item -ItemType Directory -Path $storageImagesRoot -Force | Out-Null
    foreach ($image in $seedImages) {
        Copy-Item -LiteralPath $image.FullName -Destination (Join-Path $storageImagesRoot $image.Name) -Force
    }

    $deploymentEnv = [System.IO.File]::ReadAllText($deploymentEnvPath)
    $deploymentEnv = Set-EnvValue $deploymentEnv "APP_ENV" "production"
    $deploymentEnv = Set-EnvValue $deploymentEnv "APP_DEBUG" "false"
    $deploymentEnv = Set-EnvValue $deploymentEnv "APP_URL" "https://nearby-antiquewhite-wolverine-46.hostingersite.com"
    $deploymentEnv = Set-EnvValue $deploymentEnv "DB_CONNECTION" "mysql"
    $deploymentEnv = Set-EnvValue $deploymentEnv "SESSION_DOMAIN" "null"
    $deploymentEnv = Set-EnvValue $deploymentEnv "SESSION_SECURE_COOKIE" "true"
    $deploymentEnv = Set-EnvValue $deploymentEnv "SESSION_DRIVER" "database"
    $deploymentEnv = Set-EnvValue $deploymentEnv "CACHE_STORE" "database"
    $deploymentEnv = Set-EnvValue $deploymentEnv "SANCTUM_STATEFUL_DOMAINS" "nearby-antiquewhite-wolverine-46.hostingersite.com"

    $appKey = Get-EnvValue $deploymentEnv "APP_KEY"
    if ([string]::IsNullOrWhiteSpace($appKey)) {
        $keyBytes = New-Object byte[] 32
        $random = [System.Security.Cryptography.RandomNumberGenerator]::Create()
        try {
            $random.GetBytes($keyBytes)
        }
        finally {
            $random.Dispose()
        }
        $appKey = "base64:" + [Convert]::ToBase64String($keyBytes)
        $deploymentEnv = Set-EnvValue $deploymentEnv "APP_KEY" $appKey
    }

    foreach ($requiredSetting in @("DB_HOST", "DB_DATABASE", "DB_USERNAME", "DB_PASSWORD")) {
        $settingValue = Get-EnvValue $deploymentEnv $requiredSetting
        if ([string]::IsNullOrWhiteSpace($settingValue) -or $settingValue -match "REEMPLAZAR") {
            throw "backend/.env.hostinger debe tener configurado $requiredSetting para MySQL."
        }
    }

    [System.IO.File]::WriteAllText(
        $deploymentEnvPath,
        $deploymentEnv,
        [System.Text.UTF8Encoding]::new($false)
    )
    [System.IO.File]::WriteAllText(
        (Join-Path $laravelRoot ".env"),
        $deploymentEnv,
        [System.Text.UTF8Encoding]::new($false)
    )

    Push-Location $laravelRoot
    try {
        composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
        if ($LASTEXITCODE -ne 0) {
            throw "Composer no pudo instalar las dependencias de produccion."
        }
    }
    finally {
        Pop-Location
    }

    if (-not (Test-Path (Join-Path $laravelRoot "vendor\autoload.php"))) {
        throw "No se genero laravel/vendor/autoload.php."
    }

    Copy-Item -LiteralPath (Join-Path $repoRoot "HOSTINGER.md") -Destination $stagingRoot

    Get-ChildItem $backendPublicRoot -Recurse -File -Force | ForEach-Object {
        $relative = $_.FullName.Substring($backendPublicRoot.Length).TrimStart([char]92, [char]47)
        $destination = Join-Path $publicHtmlRoot $relative
        New-Item -ItemType Directory -Path (Split-Path $destination) -Force | Out-Null

        if ($relative -eq "index.php") {
            $indexContent = Get-Content -LiteralPath $_.FullName -Raw
            if ($indexContent -notmatch [regex]::Escape("../vendor/autoload.php") `
                -or $indexContent -notmatch [regex]::Escape("../bootstrap/app.php")) {
                throw "No se reconocen las rutas de carga esperadas en public/index.php."
            }
            $indexContent = $indexContent.Replace("../vendor/autoload.php", "../laravel/vendor/autoload.php")
            $indexContent = $indexContent.Replace("../bootstrap/app.php", "../laravel/bootstrap/app.php")
            [System.IO.File]::WriteAllText(
                $destination,
                $indexContent,
                [System.Text.UTF8Encoding]::new($false)
            )
        }
        else {
            Copy-Item -LiteralPath $_.FullName -Destination $destination -Force
        }
    }

    Get-ChildItem $exportRoot -Recurse -File -Force | ForEach-Object {
        $relative = $_.FullName.Substring($exportRoot.Length).TrimStart([char]92, [char]47)
        $destination = Join-Path $publicHtmlRoot $relative
        New-Item -ItemType Directory -Path (Split-Path $destination) -Force | Out-Null
        Copy-Item -LiteralPath $_.FullName -Destination $destination -Force
    }

    Add-Type -AssemblyName System.IO.Compression
    Add-Type -AssemblyName System.IO.Compression.FileSystem
    if (Test-Path $zipPath) {
        Remove-Item -LiteralPath $zipPath -Force
    }
    $archive = [System.IO.Compression.ZipFile]::Open(
        $zipPath,
        [System.IO.Compression.ZipArchiveMode]::Create
    )
    try {
        Get-ChildItem $stagingRoot -Recurse -File -Force | ForEach-Object {
            $relative = $_.FullName.Substring($stagingRoot.Length).TrimStart([char]92, [char]47)
            $entry = $archive.CreateEntry(
                $relative.Replace("\", "/"),
                [System.IO.Compression.CompressionLevel]::Optimal
            )
            $input = [System.IO.File]::OpenRead($_.FullName)
            try {
                $output = $entry.Open()
                try {
                    $input.CopyTo($output)
                }
                finally {
                    $output.Dispose()
                }
            }
            finally {
                $input.Dispose()
            }
        }
    }
    finally {
        $archive.Dispose()
    }

    $archive = [System.IO.Compression.ZipFile]::OpenRead($zipPath)
    try {
        $entries = @($archive.Entries)
        $names = @($entries | ForEach-Object FullName)
        foreach ($required in @(
            "laravel/artisan",
            "laravel/composer.lock",
            "laravel/vendor/autoload.php",
            "laravel/.env",
            "laravel/public/index.php",
            "laravel/.env.hostinger.example",
            "laravel/storage/app/public/imagenes/portada.jpg",
            "HOSTINGER.md",
            "public_html/index.html",
            "public_html/carta/index.html",
            "public_html/ingresar/index.html",
            "public_html/index.php",
            "public_html/.htaccess"
        )) {
            if ($names -notcontains $required) {
                throw "Falta el archivo requerido en el ZIP: $required"
            }
        }

        $unsafe = @($names | Where-Object {
            $_ -match '(^|/)\.env($|\.)' `
                -and $_ -notin @("laravel/.env", "laravel/.env.hostinger.example")
        })
        if ($unsafe.Count -gt 0) {
            throw "El ZIP contiene configuracion privada: $($unsafe -join ', ')"
        }
        $frontControllerEntry = $archive.GetEntry("public_html/index.php")
        $frontControllerReader = [System.IO.StreamReader]::new($frontControllerEntry.Open())
        try {
            $frontController = $frontControllerReader.ReadToEnd()
        }
        finally {
            $frontControllerReader.Dispose()
        }
        if ($frontController -notmatch [regex]::Escape("../laravel/vendor/autoload.php") `
            -or $frontController -notmatch [regex]::Escape("../laravel/bootstrap/app.php")) {
            throw "public_html/index.php no apunta al proyecto Laravel privado."
        }
        $applicationEnvEntry = $archive.GetEntry("laravel/.env")
        $applicationEnvReader = [System.IO.StreamReader]::new($applicationEnvEntry.Open())
        try {
            $applicationEnv = $applicationEnvReader.ReadToEnd()
        }
        finally {
            $applicationEnvReader.Dispose()
        }
        if ([string]::IsNullOrWhiteSpace((Get-EnvValue $applicationEnv "APP_KEY")) `
            -or (Get-EnvValue $applicationEnv "DB_CONNECTION") -ne "mysql" `
            -or (Get-EnvValue $applicationEnv "APP_DEBUG") -ne "false") {
            throw "laravel/.env no tiene APP_KEY, MySQL y APP_DEBUG configurados."
        }

        $runtimeFiles = @($names | Where-Object {
            (
                $_ -match '(^|/)(node_modules|\.next|out)/' `
                    -or $_ -match '^(laravel|public_html)/tests/' `
                    -or $_ -match '(^|/)storage/logs/' `
                    -or (($_ -match '(^|/)storage/app/public/') `
                        -and ($_ -notmatch '^laravel/storage/app/public/imagenes/[^/]+\.(jpg|jpeg|png|webp)$')) `
                    -or $_ -match '(^|/)public/storage/'
            ) -and $_ -notmatch '/\.gitignore$'
        })
        if ($runtimeFiles.Count -gt 0) {
            throw "El ZIP incluye archivos de runtime: $($runtimeFiles -join ', ')"
        }

        foreach ($image in $seedImages) {
            $imageEntry = "laravel/storage/app/public/imagenes/$($image.Name)"
            if ($names -notcontains $imageEntry) {
                throw "Falta una imagen base en el ZIP: $imageEntry"
            }
        }

        $credentialFile = Join-Path $backendRoot ".env.hostinger"
        if (Test-Path $credentialFile) {
            $passwordLine = Get-Content $credentialFile | Where-Object { $_ -like "DB_PASSWORD=*" } | Select-Object -First 1
            $password = $passwordLine.Substring("DB_PASSWORD=".Length)
            if (-not [string]::IsNullOrWhiteSpace($password)) {
                foreach ($entry in $entries) {
                    if ($entry.FullName -ne "laravel/.env" -and $entry.Length -gt 0 `
                        -and $entry.FullName -match '\.(php|md|txt|xml|json|example|js|ts|tsx|css|html)$') {
                        $reader = [System.IO.StreamReader]::new($entry.Open())
                        try {
                            if ($reader.ReadToEnd().Contains($password)) {
                                throw "El ZIP incluye el secreto guardado en .env.hostinger."
                            }
                        }
                        finally {
                            $reader.Dispose()
                        }
                    }
                }
            }
        }
    }
    finally {
        $archive.Dispose()
    }

    Write-Output "Paquete PHP-only creado: $zipPath"
    Write-Output "Incluye vendor/, la web estatica, las imagenes base y laravel/.env configurado para MySQL."
    Write-Output "El ZIP contiene credenciales privadas: mantenlo fuera de GitHub y de public_html/."
}
finally {
    Remove-Item -LiteralPath $stagingRoot -Recurse -Force
}
