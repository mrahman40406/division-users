<?php

namespace App\Http\Controllers;

use App\Models\Division;

class HomeController extends Controller
{
    public function index()
    {
        $divisions = Division::withCount('users')->orderBy('name')->get();

        return view('home', compact('divisions'));
    }
}
