<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function settings(){
        //get id from logged in user
        $loggedInUser=(int)Auth::user()->id;
        //get list of user settings
        $userSettings=Settings::where('user_of_setting','=',$loggedInUser)->get();

        return view("profile.settings.settings",[
            //we can have first value because only one user can have 1 setting in table settings
            'set'=>$userSettings[0]
        ]);
    }
}
