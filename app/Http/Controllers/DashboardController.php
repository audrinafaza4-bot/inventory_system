<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'user' => auth()->user()?->name ?? 'Admin',
            'items_count' => Inventory::count(),
            'users_count' => User::count(),
        ];

        return view('dashboard', compact('data'));
    }
}