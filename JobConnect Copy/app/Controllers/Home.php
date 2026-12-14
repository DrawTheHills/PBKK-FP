<?php

namespace App\Controllers;

use App\Filters\RoleFilter;

class Home extends BaseController
{
    public function index()
    {
        return view('home', [
            'title'         => 'JobConnect — Lowongan yang Cocok dengan Cara Anda Bekerja',
            'dashboardPath' => session()->get('user_id')
                ? RoleFilter::homePathForRole((string) session()->get('user_role'))
                : null,
        ]);
    }
}
