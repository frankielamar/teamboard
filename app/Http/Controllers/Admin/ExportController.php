<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;

class ExportController extends Controller
{
    /** Stop spreadsheet programs from running a cell that starts with = + - @ as a formula. */
    private function safe(?string $value): string
    {
        $value = (string) $value;
        return preg_match('/^[=+\-@]/', $value) ? "'" . $value : $value;
    }

    public function staff()
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Only admins can do this.');

        ActivityLog::record('staff.exported', 'CSV export');

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Email', 'Department', 'Position', 'Phone', 'Role'], ',', '"', '');

            User::orderBy('name')->each(function ($u) use ($out) {
                fputcsv($out, [
                    $this->safe($u->name),
                    $this->safe($u->email),
                    $this->safe($u->department),
                    $this->safe($u->position),
                    $this->safe($u->phone),
                    $this->safe($u->role),
                ], ',', '"', '');
            });

            fclose($out);
        }, 'staff-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
