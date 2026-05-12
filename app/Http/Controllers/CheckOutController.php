<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Card;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CheckOutController extends Controller
{
    public function index()    {
            $card = Card::with('proudect')->where('user_id', Auth::id())->get();
            $user = User::where('id' , Auth::id())->first();
        return view('web.checkout.index',compact('card' ,'user'));
    }
}


