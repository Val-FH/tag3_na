<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Anmeldung;

class PageController extends Controller
{
public array $kurse = [ 
    'PHP 101' => 'Php Grundlagenkurs',
    'SQL 101' => 'SQL Grundlagenkurs',
    'HTML 101' => 'HTML Grundlagenkurs',
    'CSS 101' => 'CSS Grundlagenkurs',
    'Laravel für Anfänger' => 'Laravel Grundlagenkurs'];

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

public function kurse(){
    return view('kurse', [
        'kurse' => $this->kurse,
    ]);
}

public function anmeldung(){
    return view('anmeldung', [
        'kurse' => $this->kurse,
    ]);
}
public function anmeldungAuswerten(Request $request){
    $request->validate([
        'vorname' => ['required', 'string', 'min:3', 'max:255'],
        'nachname' => ['required', 'string','min:2' ,'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'kurs' => ['required'],
        'teilnahme' => ['required'],
        'startdatum' => ['nullable', 'date'],
        'bemerkung' => ['nullable', 'string','max:500'],
        'datenschutz' => ['required'],
    ]);    

Anmeldung::create([
    'vorname' => $request->input('vorname'),
    'nachname' => $request->input('nachname'),
    'email' => $request->input('email'),
    'kurs' => $request->input('kurs'),
    'teilnahme' => $request->input('teilnahme'),
    'startdatum' => $request->input('startdatum'),
    'bemerkung' => $request->input('bemerkung'),
    'datenschutz' => $request->input('datenschutz')
]);
    $vorname = $request->input('vorname');
    $nachname = $request->input('nachname');
    $email = $request->input('email');
    $kurs = $request->input('kurs');    
    $teilnahme = $request->input('teilnahme');
    $startdatum = $request->input('startdatum');
    $bemerkung = $request->input('bemerkung');
    $datenschutz = $request->input('datenschutz');

    return redirect('/danke')->with([
        'vorname' => $vorname,
        'nachname' => $nachname,
        'email' => $email,
        'kurs' => $kurs,
        'teilnahme' => $teilnahme,
        'startdatum' => $startdatum,
        'bemerkung' => $bemerkung,
        'datenschutz' => $datenschutz,
    ]);
}

public function danke(){
    return view('danke');
}

}
