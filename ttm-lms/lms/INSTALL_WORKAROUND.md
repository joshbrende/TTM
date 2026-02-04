# Installation Workaround

## Current Situation

Even with antivirus exclusion, file locking persists. This is likely due to:
1. **Cursor processes** (14 running) may be locking files
2. **Antivirus exclusion** may need a system restart to take full effect
3. **Windows Search Indexer** may still be scanning

## Recommended Solution: Close Cursor and Retry

The most effective solution is to:

1. **Save all your work in Cursor**
2. **Close ALL Cursor windows completely**
3. **Open a NEW PowerShell window** (not Cursor's terminal)
4. **Run the installation:**

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
$env:HTTP_PROXY = $null
$env:HTTPS_PROXY = $null
$env:http_proxy = $null
$env:https_proxy = $null
composer install --no-interaction
```

## Alternative: Restart Computer

If closing Cursor doesn't work:

1. **Save all work**
2. **Restart your computer** (this will:
   - Clear all file locks
   - Apply antivirus exclusion fully
   - Stop all Cursor processes)
3. **After restart, open PowerShell as Administrator**
4. **Run the installation command above**

## Why This Happens

Composer tries to:
1. Delete existing `vendor/laravel/breeze` directory
2. Extract new package files

If any process (Cursor, antivirus, Windows Search) has a handle on files in that directory, the delete operation fails, causing the entire installation to fail.

## Verification After Installation

Once installation succeeds, verify:

```powershell
# Check if files exist
Test-Path vendor\laravel\breeze\src\Console\Commands\InstallCommand.php
Test-Path vendor\spatie\laravel-permission\src\Models\Role.php

# Should return: True
```

Then continue with the setup steps in `CURRENT_STATUS_AND_NEXT_STEPS.md`.
