<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InboxController extends Controller
{
    public function home(Request $request){
        $loggedInUser=(int)Auth::user()->id;
        //list all emails for logged in user
        $inbox=Inbox::with('senders')->where('receiver','=', $loggedInUser)->orderBy('id')->paginate(5);

        return view('profile.inbox.index',[
            'inbox'=>$inbox
        ]);
    }
    public function viewMessage(Inbox $inbox){
        return view('profile.inbox.messages.view',[
            'inb'=>$inbox
        ]);
    }
}
