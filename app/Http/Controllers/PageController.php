<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PageController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * Handle the login form submission.
     * Redirects to dashboard with username as query parameter.
     */
    public function handleLogin(Request $request)
    {
        $username = $request->input('username');

        if (empty($username)) {
            $username = 'Guest';
        }

        // Redirect ke dashboard dengan membawa username
        return Redirect::route('dashboard', ['username' => $username]);
    }

    /**
     * Display the dashboard page.
     */
    public function showDashboard(Request $request)
    {
        $username = $request->query('username');
        return view('dashboard', ['username' => $username]);
    }

    /**
     * Display the profile page.
     */
    public function showProfile(Request $request)
    {
        $username = $request->query('username');
        return view('profile', ['username' => $username]);
    }

    /**
     * Display the 'pengelolaan' (management) page.
     */
    public function showPengelolaan(Request $request)
    {
        $username = $request->query('username');

        // Requirement 2: List Data (contoh array) harus ada di Controller
        $listData = [
            [
                'id' => 'SH-001',
                'nama_menu' => 'Classic Fries',
                'kategori' => 'Sides',
                'stok' => 250,
                'harga' => 15000,
            ],
            [
                'id' => 'SH-002',
                'nama_menu' => 'Baked Potato (Beef & Cheese)',
                'kategori' => 'Main Course',
                'stok' => 80,
                'harga' => 35000,
            ],
            [
                'id' => 'SH-003',
                'nama_menu' => 'Potato Wedges (Spicy)',
                'kategori' => 'Sides',
                'stok' => 120,
                'harga' => 18000,
            ],
            [
                'id' => 'SH-004',
                'nama_menu' => 'Mashed Potato (Creamy)',
                'kategori' => 'Main Course',
                'stok' => 65,
                'harga' => 28000,
            ],
             [
                'id' => 'SH-005',
                'nama_menu' => 'Lemon Tea Ice/Hot',
                'kategori' => 'Minuman',
                'stok' => 300,
                'harga' => 12000,
            ]
        ];

        // Kirim data ke view
        return view('pengelolaan', [
            'username' => $username,
            'items' => $listData
        ]);
    }
}

