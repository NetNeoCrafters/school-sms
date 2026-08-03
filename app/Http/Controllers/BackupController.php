<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DatabaseBackup;
use App\Services\DatabaseBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    protected string $disk = 'local'; // storage/app --- NOT public, backups should not be web-accessible
    protected string $folder = 'backups';

    public function index()
    {
        $backups = DatabaseBackup::with('creator')->latest()->get();

        return view('backups.index', compact('backups'));
    }

    public function store(DatabaseBackupService $service)
    {
        $sql = $service->dump();

        $fileName = 'backup-'.now()->format('Y-m-d_His').'.sql';
        $path = $this->folder.'/'.$fileName;
        Storage::disk($this->disk)->put($path, $sql);

        $backup = DatabaseBackup::create([
            'file_path' => $path,
            'file_name' => $fileName,
            'size_bytes' => Storage::disk($this->disk)->size($path),
            'created_by' => Auth::id(),
            'source' => 'manual',
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'DatabaseBackup',
            'model_id' => $backup->id,
            'new_values' => ['file_name' => $fileName, 'size_bytes' => $backup->size_bytes],
        ]);

        return back()->with('success', "Backup created: {$fileName} ({$backup->sizeForHumans()}).");
    }

    public function download(DatabaseBackup $backup)
    {
        abort_unless(Storage::disk($this->disk)->exists($backup->file_path), 404, 'Backup file no longer exists on the server.');

        return Storage::disk($this->disk)->download($backup->file_path, $backup->file_name);
    }

    public function restore(Request $request, DatabaseBackup $backup, DatabaseBackupService $service)
    {
        $request->validate([
            'confirmation' => ['required', 'in:RESTORE'],
        ], [
            'confirmation.in' => 'You must type RESTORE exactly (in capital letters) to confirm this action.',
        ]);

        abort_unless(Storage::disk($this->disk)->exists($backup->file_path), 404, 'Backup file no longer exists on the server.');

        $sql = Storage::disk($this->disk)->get($backup->file_path);

        try {
            $service->restore($sql);
        } catch (\Throwable $e) {
            return back()->with('error', 'Restore failed: '.$e->getMessage().' --- please restore a fresh backup and try again.');
        }

        $backup->update(['restored_at' => now()]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'restored',
            'model_type' => 'DatabaseBackup',
            'model_id' => $backup->id,
            'new_values' => ['file_name' => $backup->file_name],
        ]);

        return back()->with('success', "Database restored from {$backup->file_name}. Please log in again if anything looks unusual.");
    }

    public function restoreUpload(Request $request, DatabaseBackupService $service)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:sql,txt', 'max:51200'], // 50MB
            'confirmation' => ['required', 'in:RESTORE'],
        ], [
            'confirmation.in' => 'You must type RESTORE exactly (in capital letters) to confirm this action.',
        ]);

        $sql = file_get_contents($request->file('file')->getRealPath());

        try {
            $service->restore($sql);
        } catch (\Throwable $e) {
            return back()->with('error', 'Restore failed: '.$e->getMessage().' --- the uploaded file may not be a valid backup.');
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'restored_from_upload',
            'model_type' => 'DatabaseBackup',
        ]);

        return back()->with('success', 'Database restored from the uploaded file. Please log in again if anything looks unusual.');
    }

    public function destroy(DatabaseBackup $backup)
    {
        Storage::disk($this->disk)->delete($backup->file_path);
        $backup->delete();

        return back()->with('success', 'Backup deleted.');
    }
}
