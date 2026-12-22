<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Inbox;
use App\Models\RandomFolderNumber;
use App\Models\User;
use App\Services\GameService;
use App\Services\RandomFolderGeneratorService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Faker\Factory as Faker;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        //next id was used to set the next folder for user for file uploads
       // $nextId=User::max('id')+1;
       // $folderName= $nextId;
       //folder is generated then email has been sent to user to update folders
        //validate user registration
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'dbirth'=>['required','date','before:today'],
            'nickname'=>['required','max:69','min:3','string'],
            //'profilePicture'=>['required','file','mimes:jpg,png,webp,gif,svg,jpeg,tiff,arw,cr2,raw,rw2'],
        ]);
        //default picture path is null
           $picturePath=null;
           //if input profile picture have value
      //  if($request->hasFile('profilePicture')){
            //get file
          //  $file=$request->file('profilePicture');
            //get picture name
          //  $pictureName=$file->getClientOriginalName();
            //upload file
           // $file->move(public_path('uploads/'.$folderName),$pictureName);
            //create picture path will be saved to database
           // $picturePath='uploads/'.$folderName.'/'.$pictureName;
       // }
        //register user if validation has passed
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'dbirth'=>$request->dbirth,
            'nickname'=>$request->nickname,
            //profile picture can be null user can update his profile picture later
            //will remove profile picture field in registration
            'profilePicture'=>$picturePath,
            'userType'=>0
        ]);

        //random folder number generation for newly registered users
          //app url env
          //folder generation before registration that folder is used for direct file upload when folder is generated
       $app_url=env("APP_URL");
       //app urls if it is localhost cannot be processed
       if($app_url==="http://localhost"){
        $app_url="http://127.0.0.1:8000";
       }
       $prefix="profile_settings/";

       $gameServce=new RandomFolderGeneratorService($app_url,$prefix,[],[]);
       $gameServce->generateRandomFolderWithinRegistration($user);


        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
