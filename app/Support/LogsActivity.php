<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    // Panggil setelah aksi (create/update/delete) untuk simpan log
    protected function logAction(Request $request, string $action, ?Model $subject = null, ?string $description = null): void
    {
        ActivityLog::create([
            'user_id'      => optional($request->user())->id,
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'description'  => $description,
            'ip'           => $request->ip(),
            'user_agent'   => substr((string)$request->userAgent(), 0, 1000),
        ]);
    }
}
