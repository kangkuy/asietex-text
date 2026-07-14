<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocalizationController extends Controller
{
    public function language(string $lang)
    {
        session()->put('locale', $lang);
        $user = User::find(Auth::user()->id);
        $user->lang = $lang;
        $user->update();
        return redirect()->back();
    }

    public function theme(Request $request){
        $user = User::find(Auth::user()->id);
        $user->theme = $request->mode;
        $user->update();
        return response()->json(['message' => __('Theme changed')]);
    }
}
