<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bike; // Ensure you have a Bike model
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Fetch the data required by your Blade View
        $bikesCount = Bike::count();
        $usersCount = User::count();
        
        // Get 5 most recent bikes
        $recentBikes = Bike::latest()->take(5)->get(); 

        // 2. Return the view with the data
        return view('admin.dashboard', compact('bikesCount', 'usersCount', 'recentBikes'));
    }
}