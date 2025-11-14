<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    public function index()
    {
        $shoes = Shoe::orderBy('name')->get();
        return view('shoes.index', compact('shoes'));
    }

    public function show(Shoe $shoe)
    {
        return view('shoes.show', compact('shoe'));
    }
}
