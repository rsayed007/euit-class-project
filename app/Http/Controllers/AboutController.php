<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(){
        return $abouts =About::find(1);
        $msg = 'this is from about controller';
        return view('about', compact('msg', 'abouts')) ;
    }
}
