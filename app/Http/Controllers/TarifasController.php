<?php

namespace App\Http\Controllers;

class TarifasController extends Controller
{   

    public function __construct()
    {
       $this->middleware('auth');
    }
    
	  public function index()
    {
        return view("department_fares.index");
    }
    
}


