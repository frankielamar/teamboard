<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffAdminController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Only admins can do this.');
    }

    public function index()
    {
        $this->ensureAdmin();
        $staff = User::orderBy('name')->paginate(15);
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        $this->ensureAdmin();
        return view('admin.staff.form', ['member' => new User()]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'department' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'birthday' => ['nullable', 'date', 'before_or_equal:today'],
            'role' => ['required', Rule::in(['staff', 'admin'])],
        ]);

        $user = new User(collect($data)->except('role')->all());
        $user->role = $data['role'];
        $user->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member added.');
    }

    public function edit(User $staff)
    {
        $this->ensureAdmin();
        return view('admin.staff.form', ['member' => $staff]);
    }

    public function update(Request $request, User $staff)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'department' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'birthday' => ['nullable', 'date', 'before_or_equal:today'],
            'role' => ['required', Rule::in(['staff', 'admin'])],
        ]);

        // An admin cannot remove their own admin rights by accident
        if ($staff->id === auth()->id()) {
            $data['role'] = 'admin';
        }

        $fill = collect($data)->except(['role', 'password'])->all();
        if (!empty($data['password'])) {
            $fill['password'] = $data['password'];
        }
        $staff->fill($fill);
        $staff->role = $data['role'];
        $staff->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated.');
    }

    public function destroy(User $staff)
    {
        $this->ensureAdmin();
        abort_if($staff->id === auth()->id(), 403, 'You cannot delete your own account.');

        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted.');
    }
}
