$mysqlPath = 'C:\xampp\mysql'
$dataPath = Join-Path $mysqlPath 'data'
$oldDataPath = Join-Path $mysqlPath 'data_old'
$backupPath = Join-Path $mysqlPath 'backup'

if (Test-Path $dataPath) {
    if (Test-Path $oldDataPath) {
        Write-Host "data_old already exists. Attempting to remove it first..."
        Remove-Item -Path $oldDataPath -Recurse -Force -ErrorAction SilentlyContinue
    }
    Write-Host "Renaming data to data_old..."
    Rename-Item -Path $dataPath -NewName 'data_old'
}

Write-Host "Creating new data folder from backup..."
New-Item -ItemType Directory -Path $dataPath -Force
Copy-Item -Path "$backupPath\*" -Destination $dataPath -Recurse -Force

Write-Host "Restoring golden_bull and wordpress_new databases..."
if (Test-Path (Join-Path $oldDataPath 'golden_bull')) {
    Copy-Item -Path (Join-Path $oldDataPath 'golden_bull') -Destination $dataPath -Recurse -Force
}
if (Test-Path (Join-Path $oldDataPath 'wordpress_new')) {
    Copy-Item -Path (Join-Path $oldDataPath 'wordpress_new') -Destination $dataPath -Recurse -Force
}

Write-Host "Restoring ibdata1..."
if (Test-Path (Join-Path $oldDataPath 'ibdata1')) {
    Copy-Item -Path (Join-Path $oldDataPath 'ibdata1') -Destination (Join-Path $dataPath 'ibdata1') -Force
}

Write-Host "Restoration complete. Please try starting MySQL in XAMPP."
