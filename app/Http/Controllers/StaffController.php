<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $department = $request->query('department');

        $staff = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('department', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->when($department, fn ($query) => $query->where('department', $department))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $departments = User::whereNotNull('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('staff.index', compact('staff', 'search', 'department', 'departments'));
    }
}
