<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $users = User::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'q' => $q,
        ]);
    }

    public function show(User $user)
    {
        return view('admin.users.show', [
            'user' => $user,
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'about' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->phone_number = $data['phone_number'] ?? null;
        $user->status = $data['status'];
        $user->password = Hash::make($data['password']);
        $user->about = $data['about'] ?? null;
        $user->description = $data['description'] ?? null;
        $user->address = $data['address'] ?? null;
        $user->save();

        return redirect()->route('admin.users.show', $user)->with('status', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            'about' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        // Enforce blocking of username, email, phone_number modifications
        $user->name = $data['name'];
        $user->status = $data['status'];
        $user->about = $data['about'] ?? $user->about;
        $user->description = $data['description'] ?? $user->description;
        $user->address = $data['address'] ?? $user->address;
        $user->save();

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('status', 'User updated successfully.');
    }

    public function roles(User $user)
    {
        $availableRoles = ['admin', 'cashier', 'owner'];

        $currentRoles = [];
        if (!empty($user->description)) {
            try {
                $desc = json_decode($user->description, true, flags: JSON_THROW_ON_ERROR);
                if (is_array($desc) && isset($desc['roles']) && is_array($desc['roles'])) {
                    $currentRoles = array_values(array_intersect($availableRoles, $desc['roles']));
                }
            } catch (\Throwable $e) {
                // ignore invalid JSON
            }
        }
        return view('admin.users.roles', [
            'user' => $user,
            'availableRoles' => $availableRoles,
            'currentRoles' => $currentRoles,
        ]);
    }

    public function updateRoles(Request $request, User $user)
    {
        $availableRoles = ['admin', 'cashier', 'owner'];
        $roles = $request->input('roles', []);
        if (!is_array($roles)) {
            $roles = [];
        }
        // keep only allowed roles and ensure unique values
        $roles = array_values(array_unique(array_intersect($roles, $availableRoles)));

        // Merge with any other metadata if present; otherwise set fresh structure
        $payload = ['roles' => $roles];
        // If existing description is valid JSON and associative array, merge non-roles keys
        if (!empty($user->description)) {
            try {
                $existing = json_decode($user->description, true, flags: JSON_THROW_ON_ERROR);
                if (is_array($existing)) {
                    foreach ($existing as $k => $v) {
                        if ($k !== 'roles') {
                            $payload[$k] = $v;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // ignore invalid JSON, overwrite with new roles payload
            }
        }

        $user->description = json_encode($payload);
        $user->save();

        return redirect()
            ->route('admin.users.roles', $user)
            ->with('status', 'Roles updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('status', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User deleted successfully.');
    }
}
