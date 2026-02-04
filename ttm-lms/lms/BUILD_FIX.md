# Fix for Vite Build Error

The `npm run build` command is failing due to Windows file locking issues with esbuild. Here are the solutions:

## Solution 1: Run Dev Server (Recommended)

Open a **NEW PowerShell window** (outside of Cursor) and run:

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
npm run dev
```

Keep this window open. The Vite dev server will serve assets dynamically without needing to build them.

Then refresh your browser at http://localhost:8000

## Solution 2: Build in Separate Terminal

Open a **NEW PowerShell window** (outside of Cursor) and run:

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
npm run build
```

This should work because file locks from Cursor won't interfere.

## Solution 3: Temporary Workaround

If you need the app to run immediately without building, you can temporarily modify `resources/views/layouts/app.blade.php` to comment out the Vite directive:

```blade
<!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
```

Then add direct links to your TTM assets instead. However, this is not recommended for production.

## Why This Happens

Windows file locking (EPERM errors) occurs when:
- Antivirus software scans files
- Windows Search Indexer indexes files
- Cursor/IDE processes hold file locks
- Other processes access the files

Running commands in a separate terminal window usually resolves this.
