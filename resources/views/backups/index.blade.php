@extends('layouts.app')
@section('title', 'Backup & Restore')

@section('content')
<h4 class="fw-semibold mb-1"><i class="bi bi-hdd-network"></i> Backup & Restore</h4>
<p class="text-muted small mb-3">
    Backups are full snapshots of the school database (students, marks, results,
    everything). Take one regularly, and always before making risky changes.
</p>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="d-flex gap-2 mb-4">
    <form method="POST" action="{{ route('backups.store') }}">
        @csrf
        <button class="btn btn-maroon"><i class="bi bi-download"></i> Backup Now</button>
    </form>
    <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#uploadRestoreModal">
        <i class="bi bi-upload"></i> Restore from Uploaded File
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>File</th>
                    <th>Size</th>
                    <th>Created By</th>
                    <th>Date</th>
                    <th>Last Restored</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($backups as $backup)
                    <tr>
                        <td><i class="bi bi-file-earmark-zip"></i> {{ $backup->file_name }}</td>
                        <td>{{ $backup->sizeForHumans() }}</td>
                        <td>{{ $backup->creator->name ?? 'System' }}</td>
                        <td>{{ $backup->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $backup->restored_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('backups.download', $backup) }}" class="btn btn-sm btn-outline-secondary" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger" title="Restore this backup"
                                data-bs-toggle="modal" data-bs-target="#restoreModal{{ $backup->id }}">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                            <form action="{{ route('backups.destroy', $backup) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete this backup file permanently?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-secondary" title="Delete backup file">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Restore confirmation modal --}}
                    <div class="modal fade" id="restoreModal{{ $backup->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('backups.restore', $backup) }}" method="POST" class="modal-content">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle"></i> Confirm Restore</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        This will <strong>replace all current data</strong> in the system with the
                                        contents of <strong>{{ $backup->file_name }}</strong>. Anything entered
                                        after that backup was made will be lost.
                                    </p>
                                    <p class="text-muted small">Consider taking a fresh backup first, in case you change your mind.</p>
                                    <label class="form-label">Type <strong>RESTORE</strong> to confirm:</label>
                                    <input type="text" name="confirmation" class="form-control" autocomplete="off" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button class="btn btn-danger">Yes, Restore This Backup</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">No backups yet. Click "Backup Now" to create the first one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Restore from an uploaded .sql file (e.g. one downloaded earlier and kept elsewhere) --}}
<div class="modal fade" id="uploadRestoreModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('backups.restore-upload') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle"></i> Restore from Uploaded File</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">
                    Use this only if you have a backup .sql file that isn't in the list
                    above (e.g. one you downloaded to a USB drive earlier).
                </p>
                <label class="form-label">Backup File (.sql)</label>
                <input type="file" name="file" class="form-control mb-3" accept=".sql,.txt" required>
                <label class="form-label">Type <strong>RESTORE</strong> to confirm:</label>
                <input type="text" name="confirmation" class="form-control" autocomplete="off" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger">Yes, Restore This File</button>
            </div>
        </form>
    </div>
</div>
@endsection
