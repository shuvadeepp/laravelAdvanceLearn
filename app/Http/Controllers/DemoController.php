<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DemoController extends Controller
{
    public function submit_user(Request $request)
    {
        // $user = User::create(['name' => 'John', 'email' => 'j@mail.com']);
        $user = new User(); 
        // $user = User::create($request->all()); 
        $user = User::find(1);
        // $user->update($request->all()); 
        $user->updateOrCreate($request->all()); 
        $user->save();
        // dd($user);
        return $user;
    }
}
