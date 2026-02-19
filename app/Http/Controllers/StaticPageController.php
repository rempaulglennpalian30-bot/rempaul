<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class StaticPageController extends Controller

{
    public function about(){
        return view('staticpages/about');
    }
    public function contactus(){
        return view('staticpages/contactus');
    }
    public function welcome(){
        return view('staticpages/welcome');
    }
    public function services(){
        return view('staticpages/services');
    }
}