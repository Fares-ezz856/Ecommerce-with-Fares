<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThemeController extends Controller
{
    public function update(Request $request){
        $request->validate([
            'theme' => 'required|in:light,dark',
        ]);

        $user=Auth::user();
        $user->update([
            'theme' => $request->theme
        ]);

        return response()->json(['status'=>'success']);
    }
}

