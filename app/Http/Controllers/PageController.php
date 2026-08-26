<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{

public function welcome(){
    return view('welcome' );
}
public function kontakt(){
    return view('kontakt' );
}
public function impressum(){
    return view('impressum' );
}
public function pinguine(){
    return view('pinguine' );
}

}
