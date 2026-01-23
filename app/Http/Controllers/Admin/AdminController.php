<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Property;
use App\Models\MpesaTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_properties' => Property::count(),
            'total_revenue' => MpesaTransaction::where('status', 'completed')->sum('amount'),
            'recent_transactions' => MpesaTransaction::latest()->limit(10)->get(),
        ];

        return view('admin.dashboard', $stats);
    }

    /**
     * Manage users
     */
    public function manageUsers()
    {
        $users = User::paginate(20);
        return view('admin.users', ['users' => $users]);
    }

    /**
     * Edit user
     */
    public function editUser(User $user)
    {
        return view('admin.edit-user', ['user' => $user]);
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$user->id}",
            'phone' => "required|unique:users,phone,{$user->id}",
            'role' => 'required|in:customer,agent,admin',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users')
                       ->with('success', 'User updated successfully!');
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')
                       ->with('success', 'User deleted successfully!');
    }

    /**
     * Manage properties
     */
    public function manageProperties()
    {
        $properties = Property::paginate(20);
        return view('admin.properties', ['properties' => $properties]);
    }

    /**
     * View transactions
     */
    public function transactions()
    {
        $transactions = MpesaTransaction::with('user')->latest()->paginate(20);
        return view('admin.transactions', ['transactions' => $transactions]);
    }
}
