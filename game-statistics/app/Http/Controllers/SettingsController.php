<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use App\Models\RandomFolderNumber;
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
    public function updateFolder(Request $request, Settings $setting){

           $loggedInUser=(int)Auth::user()->id;
           $admin=env("MAIN_ADMIN_ID");

       $validated=$request->validate([
            'default_picture_upload_folder'=>'required|string',
            'new_picture_upload_folder'=>'required|string',
            'default_file_upload_folder'=>'required|string',
            'new_file_upload_folder'=>'required|string',
            'confirm_picture_folder_update'=>'nullable|integer:0,1',
            'confirm_file_upload_folder'=>'nullable|integer:0,1'
        ]);

        //if confired that picture folder update and file upload folder update
        //of course only valid value is 1 otherwise do not do anything
        //new folder should be marked with values null default picture folder or default file folder shoudl be changed from
        //default to current new folder
        //also send email to logged in user when folders has been changed with a previous name of folder to new name of folder
        $msg="";
        if($request->input("confirm_picture_folder_update")===null || (int)$request->input("confirm_picture_folder_update")===0){
            $validated["confirm_picture_folder_update"]=0;
        }else{
            $msg.="Current default folder for pictures ".$setting->default_picture_upload_folder." is being changed to folder ".$setting->new_picture_upload_folder.". Date and time of change: ".now()." ";
            $validated["default_picture_upload_folder"]=$validated["new_picture_upload_folder"];
            $validated["new_picture_upload_folder"]=null;
        }
        if($request->input("confirm_file_upload_folder")===null || (int)$request->input("confirm_file_upload_folder")===0){
             $validated["confirm_file_upload_folder"]=0;
        }else{
            $msg.="Current default folder for file uploads ".$setting->default_file_upload_folder." is being changed to folder ".$setting->new_file_upload_folder.". Date and time of change: ".now()." ";
            $validated["default_file_upload_folder"]=$validated["new_file_upload_folder"];
            $validated["new_file_upload_folder"]=null;
        }
        //values for confirming picture folder update and file upload folder update will be changed when folder in public or private storage has been changed.
        //this will be implemented later on.
        if($msg!=""){
        //message is being send only if folders has been changed.
        Inbox::create([
            "subject"=>"Folder change",
            "message"=>$msg,
            //sender is main system admin
            //id is defined in env file
            "sender"=>$admin,
            "receiver"=>$loggedInUser,
            "message_sent"=>now(),
            "message_received"=>now()
        ]);
        }
        //note: message recieved should be maybe updated when user sees message. This will also  be implemented later.
        $setting->update($validated);

        return redirect()->route('profile.settings.settings')->with('status','Successfully updated setting information.');
    }
    public function folderSetting(RandomFolderNumber $folder){

           //get id from logged in user
        $loggedInUser=(int)Auth::user()->id;
        //get list of user settings
        $userSettings=Settings::where('user_of_setting','=',$loggedInUser)->get();
        //folder number is in url need to extract that number

        return view('profile.settings.settings',[
            'folderNumber'=>$folder,
        //we can have first value because only one user can have 1 setting in table settings
            'set'=>$userSettings[0]
        ]);
    }
}
