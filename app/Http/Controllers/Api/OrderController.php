<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //get customer's order history
    public function index(Request $request){
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->latest()
            ->paginate(10);
        return response()->json(
            [
                'success' => true,
                'data' => $orders
            ]
        );
    }
    //get one order
    public function show(Request $request,$id){
        $order = $request->user()
            ->orders()
            ->with('items')
            ->findOrFail($id);

        return response()->json ([
            'success'=>true,
            'data' => $order
        ]);
    }
}
