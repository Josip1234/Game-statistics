<?php

namespace Database\Seeders;

use App\Models\Inbox;
use App\Models\RandomFolderNumber;
use App\Models\User;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;


class RandomFolderNumberSeederWithListCheck extends Seeder
{
    /**
     * Run the database seeds.
     * //seeder without factory with check id-s
     * ovaj seeder koristiti
     */
    public function run(): void
    {
       //app url env
       $app_url=env("APP_URL");
       //app urls if it is localhost cannot be processed
       if($app_url==="http://localhost"){
        $app_url="http://127.0.0.1:8000";
       }
       $prefix="profile_settings/";
       //need list of user ids-first
         $user_ids=User::orderBy('id')->get('id');

        //need to get list of already inserted numbers in database need two columns random number and user assignment
        $already_inserted=RandomFolderNumber::orderBy('id')->get(['random_number','user_assigned']);



        //need to check if data in already items exists
        if((int)count($already_inserted)===0){
            //we are seeding every user then
            //Model::updateOrCreate
             $numberOfInsertElements=count($user_ids);
            $faker=Faker::create();
            foreach ($user_ids as $value) {

                 $random=$faker->unique()->numberBetween(1);
                 $user_assigned=$value['id'];
                 RandomFolderNumber::create([
                    "random_number"=>$random,
                    "mark_of_assignment"=>'u',
                    "user_assigned"=>$user_assigned
                   ]);
                   //only admins can start db seeders so we should get data from auth user
                   //we can get data from auth only in web application! need to remember that
                   //admin is 1 so we need random admin users as sender
                   if($numberOfInsertElements<11){
                     //next id of inserted folder need to create url
                 $nextFolderId=RandomFolderNumber::max('id');
                         Inbox::create([
                        "subject"=>"Genrated random folder number",
                         "message"=> "To update your folder name, go to this url:<br>"."<a  href='".$app_url."/".$prefix.$nextFolderId."/settings' class='text-blue-700'>".$random."</a>",
                        "sender"=>1,
                        "receiver"=>$user_assigned,
                        "message_sent"=>now(),
                   ]);
                   }else{
                     //next id of inserted folder need to create url
                 $nextFolderId=RandomFolderNumber::max('id');
                         Inbox::create([
                        "subject"=>"Genrated random folder number",
                         "message"=> "To update your folder name, go to this url:<br>"."<a  href='".$app_url."/".$prefix.$nextFolderId."/settings' class='text-blue-700'>".$random."</a>",
                        "sender"=>$faker->randomElement([1,9,16,17,21,22,24,28,30,31,33]),
                        "receiver"=>$user_assigned,
                        "message_sent"=>now(),
                   ]);
                   }

            }


        }else{

            //need to compile list of unassigned user id-s which needs to be seeded
            //first loop is already inserted data second loop user ids because there can be more users than random number in random folder number table.

            foreach ($already_inserted as $value) {
                foreach ($user_ids as $key=> $value2) {
                    //remove from list of users if value is assigned
                    //at the end we get unassigned user list
                    if($value["user_assigned"]===$value2["id"]){
                         unset($user_ids[$key]);
                         break;
                    }
                }
            }
          //we will create list of unique values while checking already inserted list of inserted numbers
          //number of insert elements equals number or non assigned values
          $numberOfInsertElements=count($user_ids);
          $listOfUniqueRandomNumbersForInsert=array();
          $faker=Faker::create();

          for($i=0;$i<$numberOfInsertElements;$i++){
             $generateNumber=$faker->numberBetween(1);
             foreach ($already_inserted as $val) {
                //if generated number is equal number in database subtract counter exit
                //from foreach loop otherwise generate number add unique number to the list of unique numbers for seed
                //exit foreach loop go to next number
                 if($generateNumber===$val["random_number"]){
                    $i--;
                    break;
                 }else{
                    $listOfUniqueRandomNumbersForInsert[]=$generateNumber;
                    break;
                 }
             }
          }
          //we have unique numbers, we have unassigned user list (user_id list declared on start just removed users from list
          // who already has assigned values )

            foreach ($listOfUniqueRandomNumbersForInsert as $value4) {


                $randomNumber=$value4;
                $mark_of_assignment='u';

                foreach ($user_ids as $k=>$value5) {
                    $user_assigned=$value5["id"];
                    //remove already set users from the list
                    unset($user_ids[$k]);
                    break;
                }
                //safeguard for not inserting into database empty values just in case
                if(!empty($random_number) && !empty($mark_of_assignment) || !empty($user_assigned)){
                     RandomFolderNumber::create([
                    "random_number"=>$randomNumber,
                    "mark_of_assignment"=>$mark_of_assignment,
                    "user_assigned"=>$user_assigned
                   ]);
                }
                      if($numberOfInsertElements<11){
                         //next id of inserted folder need to create url
                 $nextFolderId=RandomFolderNumber::max('id');
                         Inbox::create([
                        "subject"=>"Genrated random folder number",   //{folder}/settings
                         "message"=> "To update your folder name, go to this url:<br>"."<a  href='".$app_url."/".$prefix.$nextFolderId."/settings' class='text-blue-700'>".$randomNumber."</a>",
                        "sender"=>1,
                        "receiver"=>$user_assigned,
                        "message_sent"=>now(),
                   ]);
                      }else{
                         //next id of inserted folder need to create url
                 $nextFolderId=RandomFolderNumber::max('id');
                        Inbox::create([
                         "subject"=>"Genrated random folder number",
                         "message"=> "To update your folder name, go to this url:<br>"."<a  href='".$app_url."/".$prefix.$nextFolderId."/settings' class='text-blue-700'>".$randomNumber."</a>",
                         "sender"=>$faker->randomElement([1,9,16,17,21,22,24,28,30,31,33]),
                        "receiver"=>$user_assigned,
                         "message_sent"=>now(),
                ]);
                      }


            }


        }


    }
}
