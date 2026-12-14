<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dinosaur;

class DinosaurController extends Controller
{
    public function index()
    {
        return Dinosaur::orderBy('name')->get();
    }
}
