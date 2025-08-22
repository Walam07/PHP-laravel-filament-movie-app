<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeEmail;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function registerUser(Request $request)
    {
        // ... validation logic would go here

        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);

        // Dispatch the job to be processed in the background
        dispatch(new SendWelcomeEmail($user));

        return redirect('/home')->with('success', 'Registration successful!');
    }
}