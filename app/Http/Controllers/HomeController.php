<?php

namespace App\Http\Controllers;
use App\models\Employee;


use Illuminate\Http\Request;
use App\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    //  public function index() //used for getting the employees entered by the user 
    // {
    //     $user_id=auth()->User()->id;
    //     $user=User::find($user_id);
    //     return view('employee.showemployee')->with('employees', $user->employees);
    // }
}
