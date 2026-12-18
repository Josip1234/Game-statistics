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
        $inbox=Inbox::with(['senders','receivers'])->where('receiver','=', $loggedInUser)->orderBy('id')->paginate(5);

        return view('profile.inbox.index',[
            'inbox'=>$inbox
        ]);
    }
    public function viewMessage(Inbox $inbox){
        //update message recieved when user clicks on view message
        if($inbox["message_received"]==null){
            Inbox::where("id","=",$inbox->id)->update([
                "message_received"=>now()
            ]);
        }
        return view('profile.inbox.messages.view',[
            'inb'=>$inbox
        ]);
    }
    public function reply(Inbox $inbox){

        return view('profile.inbox.messages.reply',[
            'inb'=>$inbox
        ]);
    }
    public function sendMessage(Request $request, Inbox $inb){

         $validated=$request->validate([
            "subject"=>'required|min:1|max:255',
            "message"=>'required|min:2|max:255',
            "sender"=>'required|numeric|min:1',
            "receiver"=>'required|numeric|min:1',
        ]);

        //update message sent with new date
        $inb->message_sent=$inb->updateDate();
        //update message value
        $inb->message=$request->input('message');
        //update sender
        $inb->sender=$request->input('sender');
        //update reciever
        $inb->receiver=$request->input('receiver');
         //update message received with new date
        //$inb->message_received=$inb->updateDate();
        //message received will be updated when user reads message first time

        Inbox::create([
            "subject"=>$inb->subject,
            "message"=>$inb->message,
            "sender"=>$inb->sender,
            "receiver"=>$inb->receiver,
            "message_sent"=>$inb->message_sent,
            //"message_received"=>$inb->message_received
            //message received will be updated when reciver reads first time this message.
        ]);
        return redirect()->route('profile.inbox.inbox')->with('status','Message successfully replied.');
    }
    public function deleteEmail(Inbox $inb){
        $inb->delete();
        return redirect()->route('profile.inbox.inbox')->with('status','Message successfully deleted.');
    }
    public function newEmail(){

        $receivers=User::orderBy('id')->get();
        return view('profile.inbox.messages.new',[
            'rec'=>$receivers
        ]);
    }
    public function storeEmail(Request $request){
        $validated=$request->validate([
             "subject"=>'required|min:1|max:255',
            "message"=>'required|min:2|max:255',
            "sender"=>'required|numeric|min:1',
            "receiver"=>'required|numeric|min:1',
            "message_sent"=>'required|date',
            "message_received"=>'nullable|date'
        ]);
        Inbox::create($validated);
        return redirect()->route('profile.inbox.inbox')->with('status',"Email successfully sent.");

    }
}
