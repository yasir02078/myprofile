<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    ///   uuse to load login form
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */

    // use for loading login form
    public function create()
    {
        return view('auth.loginform');
    }

    /**
     * Store a newly created resource in storage.
     */
    //use to login the user //
    public function store(Request $request)
    {

        if (Auth::check()) {
        return redirect()->route('records.index');
    }
        $request->validate([

            'email'=>'required',
            'password'=>'required'


        ]);

       
           
    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        return redirect()->route('records.index');
    }

    return back()->with('error', 'Invalid email or password.');

    }

    /**
     * Display the specified resource.
     */
    // public function show(cr $cr)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(cr $cr)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, cr $cr)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     */
  public function logout(Request $request)
{
    Auth::logout(); // Logs out the user

    // Invalidate and regenerate session for security
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Redirect to login or home page
    return redirect()->route('auth.create');
}
}
