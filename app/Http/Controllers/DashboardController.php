<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $auth = Auth::user();
        if ($auth->role == 'admin') {
            $data = [
                'total_users' => User::count(),
                'requests' => Letter::where('status', 'menunggu')->get(),
                'total_surat' => Letter::all(),
            ];
        } else {
            $data = [
                // 'dispositions' => $auth->dispositions,
                'dispositions' => $auth->dispositions()->wherePivot('done',false)->get(),
                'total_surat' => Letter::where('user_id', $auth->id)->get(),
            ];
        }
        return view('pages.dashboard', compact('data'));
    }
}
