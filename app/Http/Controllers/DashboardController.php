<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $user = 'amir fouda';
        return view('dashboard.index',compact('user'));
    }
}
