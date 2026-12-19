<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Welcome Customer',
        ]);
    }
}
