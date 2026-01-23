<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show user dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $properties = Property::where('user_id', $user->id)->latest()->get();
        $transactions = $user->transactions()->latest()->limit(5)->get();

        return view('user.dashboard', [
            'properties' => $properties,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Show profile
     */
    public function profile()
    {
        return view('user.profile', ['user' => Auth::user()]);
    }

    /**
     * Update profile
     */
    public function updateProfile()
    {
        // Implementation for updating profile
    }
}
