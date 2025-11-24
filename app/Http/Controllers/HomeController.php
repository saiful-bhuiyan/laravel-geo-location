<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $users = User::paginate(50);
        return view('admin.dashboard.index', compact('users'));
    }

    public function showMap($id)
    {
        $user = User::findOrFail($id);
        return view('admin.dashboard.map', compact('user'));
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        return redirect()->back()->with('status', 'Cache cleared successfully!');
    }
}
