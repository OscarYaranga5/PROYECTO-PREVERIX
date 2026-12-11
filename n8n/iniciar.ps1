# Inicia n8n localmente con las variables privadas del proyecto. No imprimir ni publicar .env.
$ProjectRoot = Split-Path -Parent $PSScriptRoot
$WorkspaceDir = Split-Path -Parent $ProjectRoot
$EnvPath = Join-Path $ProjectRoot '.env'
if (-not (Test-Path -LiteralPath $EnvPath)) { throw 'Falta el archivo .env del proyecto.' }
Get-Content -LiteralPath $EnvPath | ForEach-Object {
    if ($_ -match '^(GEMINI_API_KEY|GEMINI_MODEL|PREVERIX_N8N_TOKEN)=(.*)$') {
        Set-Item -Path ('Env:' + $matches[1]) -Value $matches[2].Trim()
    }
}
if (-not $env:GEMINI_API_KEY -or -not $env:PREVERIX_N8N_TOKEN) { throw 'Configura GEMINI_API_KEY y PREVERIX_N8N_TOKEN en .env.' }
if (-not $env:GEMINI_MODEL) { $env:GEMINI_MODEL = 'gemini-3.5-flash-lite' }
$env:N8N_USER_FOLDER = Join-Path $WorkspaceDir 'n8n-data'
$env:N8N_BLOCK_ENV_ACCESS_IN_NODE = 'false'
$env:N8N_LISTEN_ADDRESS = '127.0.0.1'
$env:N8N_SECURE_COOKIE = 'false'
$LocalNode = Join-Path $WorkspaceDir 'node24\node_modules\node\bin\node.exe'
$LocalN8n = Join-Path $WorkspaceDir 'n8n-node24\node_modules\n8n\bin\n8n'
if ((Test-Path -LiteralPath $LocalNode) -and (Test-Path -LiteralPath $LocalN8n)) {
    & $LocalNode $LocalN8n start
} elseif (Get-Command n8n -ErrorAction SilentlyContinue) {
    & n8n start
} else {
    throw 'Instala n8n y Node.js compatible antes de ejecutar este script.'
}
