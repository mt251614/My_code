<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
      /**
     * 顯示儀表板
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 回傳 resources/views/dashboard.blade.php
        return view('dashboard');
    }
}
