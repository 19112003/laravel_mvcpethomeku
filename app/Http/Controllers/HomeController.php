<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pet;
use App\Models\Service;
use App\Models\Transaksi;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('home', [
            'userCount'       => User::count(),
            'petCount'        => Pet::count(),
            'serviceCount'    => Service::count(),
            'transaksiCount'  => Transaksi::count(),
            'recentTransaksis'=> Transaksi::with(['user', 'service'])
                                    ->latest()
                                    ->limit(5)
                                    ->get(),
        ]);
    }
}
