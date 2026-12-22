<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        //folder name
        //previous version was logged in user id
         // $folderName=auth()->guard()->user()->id;
         //folder name should be from database
         $folderName=Settings::with('users')->where('user_of_setting','=',auth()->guard()->user()->id)->get();

          //picture path
        $picturePath=null;
        //if file has been uploaded
        if($request->hasFile('profilePicture')){
            //request file values from input form
            $file=$request->file('profilePicture');
            //get picture name
            $pictureName=$file->getClientOriginalName();
            //upload file
            //$file->move(public_path('uploads/'.$folderName),$pictureName);
            $file->move(public_path($folderName[0]->default_picture_upload_folder),$pictureName);
            //make picture path
            $picturePath=$folderName[0]->default_picture_upload_folder.'/'.$pictureName;

        }
        //validate user request
        $request->user()->fill($request->validated());
        //The isDirty method determines if any attributes have been changed since the model was loaded. You may pass a specific attribute name to ...
        //if email has been changed set email verified to null
        //this is default to laravel maybe we dont need that
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        //change profile picture file values to picture path it will be saved to database
        $request->user()->profilePicture=$picturePath;

        //if validation successfull save changes
        $request->user()->save();
        //redirect user to profile edit with status with message profile successfully updated
        return Redirect::route('profile.edit')->with('status', 'Profile successfully updated.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
