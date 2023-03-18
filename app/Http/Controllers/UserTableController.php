<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserTableController extends Controller
{
    public function index(Request $request)
    {

        return view('layouts/usertable');
    }
}
