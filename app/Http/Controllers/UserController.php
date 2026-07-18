<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getUserDetails()
    {
        return response()->json([
           "name" => 'kalpana',
            "role" => "admin",
            'create_at' => 'today',
            'update_at' => 'yesterday'
        ]);
    }
}
