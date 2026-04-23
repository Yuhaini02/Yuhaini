<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class FormController extends Controller {
    public function formdaftar(){
        return view ('register');
    }

public function kirim (Request $rekues)
{
    $firstname = $rekues -> input ("firstname");
    return view('welcome', ['firstname' => $firstname]);
}
}