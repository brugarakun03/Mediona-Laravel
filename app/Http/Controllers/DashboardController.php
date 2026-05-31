<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 

class DashboardController extends Controller
{
    public function showdashboard()
    {
        // 1. Kukunin ang totoong bilang ng rehistradong users mula sa database
        $totalUsers = User::count(); 
        
        // 2. Mga pansamantalang static data habang wala ka pang Menu o Order models
        $totalMenus = 86; 
        $activeOrders = 24;
        $cancelledOrders = 3;

        // 3.  HETO NA YUNG RETURN VIEW: Ipapadala natin ang dashboard view KASAMA ang mga variables
        return view('dashboard', compact('totalUsers', 'totalMenus', 'activeOrders', 'cancelledOrders'));
    }
}