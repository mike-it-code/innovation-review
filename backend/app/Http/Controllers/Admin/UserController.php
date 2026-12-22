<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::orderByRaw("CASE WHEN role = 'super_admin' THEN 0 ELSE 1 END")->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('admin.users.index')->with('status', 'Editorial account created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);

        if ($user->is($request->user()) && $data['role'] !== 'super_admin') {
            return back()->withInput()->withErrors(['role' => 'You cannot remove your own super admin role.']);
        }
        if ($user->isSuperAdmin() && $data['role'] !== 'super_admin' && User::where('role', 'super_admin')->count() <= 1) {
            return back()->withInput()->withErrors(['role' => 'At least one super admin account must remain.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'Editorial account updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->count() <= 1) {
            return back()->withErrors(['user' => 'At least one super admin account must remain.']);
        }
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Editorial account removed.');
    }

    /**
     * @return array{name: string, email: string, role: string, password?: string}
     */
    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', 'in:super_admin,admin'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(12)],
        ]);
    }
}
