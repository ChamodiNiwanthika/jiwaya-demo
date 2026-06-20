<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
      // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if(Auth::user()->is_active == 1)
        {
            if(Auth::user()->user_role_id = 4){
                return redirect()->route('dashboard.index');
            }
            else if(Auth::user()->user_role_id = 3)
            {
                return redirect()->route('dashboard.assign_index');
            }
            else{
                return view('home');
            }

        }
        else{
            return view('home');
        }

    }
}

