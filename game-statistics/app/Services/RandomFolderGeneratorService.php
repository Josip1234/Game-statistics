<?php
namespace App\Services;

use App\Models\Inbox;
use App\Models\RandomFolderNumber;
use App\Models\Settings;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Eloquent\Casts\AsCollection;

class RandomFolderGeneratorService{
    public function __construct(private string $app_url,private string $prefix, private mixed $user_ids, private mixed $already_inserted)
    {
         //app url env if app url is localhost change it to localhost ip we need correct url for message url
        $this->app_url=(($app_url=="")?(env("APP_URL")==="http://localhost"?self::returnNewAppUrl():env("APP_URL")):$app_url);
        //url prefix
        $this->prefix=($prefix=="")?"profile_settings/":$prefix;
        //need list of user ids-first get from database if list is empty or value is null or it is empty string
        $this->user_ids=(self::numberOfElementsInList($user_ids)==0 || $user_ids=="" || $user_ids==null)?User::orderBy('id')->get('id'):$user_ids;
        //need to get list of already inserted numbers in database need two columns random number and user assignment
        //get from database if list is empty or value is null or it is empty string
        $this->already_inserted=(self::numberOfElementsInList($already_inserted)==0 || $already_inserted=="" || $already_inserted==null)?RandomFolderNumber::orderBy('id')->get(['random_number','user_assigned']):$already_inserted;
    }
   //return new app url
    private function returnNewAppUrl(){
        $newAppUrl="http://127.0.0.1:8000";
        return $newAppUrl;
    }
    //need to check if data in already inserted exists
    //return true if exists return false if not exists
    private function checkIfDataExists(mixed $already_inserted):bool{
        $dataExists=false;
        if(self::numberOfElementsInList($already_inserted)>0){
            $dataExists=true;
        }
        return $dataExists;
    }
    // $numberOfInsertElements=count($user_ids);
    private function numberOfElementsInList(mixed $list):int{
       return (int)count($list);
    }
    //initialize faker
    private function initFaker(){
        $faker=Faker::create();
        return $faker;
    }
    //create data
    //need mark of assignment a or u
    //need user assigned id that is reciever
    //need random range min and max
    //if min is null put min value to 1
    //need initialized faker
    private function createRandomFolderData(string $mark_of_assignment,int $userAssigned, int|null $min, int|null $max):array{
        if($min===null){
            $min=1;
        }
        $created=[];
        $faker=self::initFaker();
        if($max===null){
             $random=$faker->unique()->numberBetween($min);
        }else{
             $random=$faker->unique()->numberBetween($min,$max);
        }
        $created[]=[
            "random_number"=>$random,
            "mark_of_assignment"=>$mark_of_assignment,
            "user_assigned"=>$userAssigned
        ];
        return $created;
    }
    //create message data
    private function createMessageData(string $subject, string $message, int $sender, int $receiver):array{
        $msgData=[];
        $msgData[]=[
            "subject"=>$subject,   //{folder}/settings
            "message"=> $message,
            "sender"=>$sender,
            "receiver"=>$receiver,
            "message_sent"=>now(),
        ];
        return $msgData;
    }
    //this is a function which implements seeder logic
    //seeder name is RandomFolderNumberSeederWithListCheck
    public function createSeederLogic(){
         //app url env
        $appUrl=$this->app_url;
        $prefix=$this->prefix;
         //need list of user ids-first
         $userids=$this->user_ids;
        //need to get list of already inserted numbers in database need two columns random number and user assignment
        $alreadyInserted=$this->already_inserted;

         //need to check if data in already items exists
         if(self::checkIfDataExists($alreadyInserted)===0){
                //we are seeding every user then
                $numberOfInsertElements=self::numberOfElementsInList($userids);
                $index=0;
                foreach ($userids as $value) {
                     $randomFolderNumberData[]=self::createRandomFolderData('a',$value['id'],null,null);
                    // $random=$randomFolderNumberData[$index]["random_number"];
                    $random=self::getRandomNumberFromArray($index,"random_number",$randomFolderNumberData);
                     $index++;
                     //only admins can start db seeders so we should get data from auth user
                     //we can get data from auth only in web application! need to remember that
                     //admin is 1 so we need random admin users as sender
                       if($numberOfInsertElements<11){
                          //next id of inserted folder need to create url
                          $nextFolderId=RandomFolderNumber::max('id');
                          $msgData[]=self::createMessageData(
                            "Genrated random folder number",
                            "To update your folder name, go to this url:<br>"."<a  href='".$appUrl."/".$prefix.$nextFolderId."/settings' class='text-blue-700'>".$random."</a>",
                            1,
                            $value['id']
                          );

                       }else{
                            //next id of inserted folder need to create url
                             $nextFolderId=RandomFolderNumber::max('id');
                             $ids=self::getUserIds();
                             $msgData[]=self::createMessageData(
                                'Genrated random folder number',
                                "To update your folder name, go to this url:<br>"."<a  href='".$appUrl."/".$prefix.$nextFolderId."/settings' class='text-blue-700'>".$random."</a>",
                                self::getRandomAdminId(),
                                $value['id']
                             );

                       }
                }
         }else{
            //need to compile list of unassigned user id-s which needs to be seeded
            //first loop is already inserted data second loop user ids because there can be more users than random number in random folder number table.
            $unassignedUserIds=self::removeUserIdsOnAlreadyAssignedFolders("user_assigned",$alreadyInserted,$userids);
            $listOfUniqueValues=self::createListOfUniqueValues($userids,$alreadyInserted);
            //we have unique numbers, we have unassigned user list (user_id list declared on start just removed users from list
          // who already has assigned values )
            dd(self::processUniqueAndUnassignedLists($listOfUniqueValues,$unassignedUserIds,'a',self::numberOfElementsInList($this->user_ids))[1]);
         }

    }

    //get user ids from database as array which they are admins
    private function getUserIds():mixed{
        $userIds=User::where("userType","=","1")->orderBy('id')->get("id");
        return $userIds;
    }
   //fetch array value
   private function getRandomNumberFromArray(int $index, string $key, array $array){
        return $array[$index][$key];
   }
   //fetch random admin id
   private function getRandomAdminId():int{
        $listOfAdmins=self::getUserIds();
        $faker=self::initFaker();
        $index=$faker->numberBetween(0,self::numberOfElementsInList($listOfAdmins));
        $randId=$listOfAdmins[$index]["id"];
        return $randId;
   }
   //remove values from list
   private function removeUserIdsOnAlreadyAssignedFolders(string $keyToRemove, mixed $already_inserted, mixed $user_ids):mixed{
        $listOfUsers=array();
        foreach ($already_inserted as $value) {
            foreach($user_ids as $key=>$value2){
                //remove from list of users if value is assigned
                //at the end we get unassigned user list
                  if($value[$keyToRemove]===$value2["id"]){
                         unset($user_ids[$key]);
                         break;
                    }
            }
        }
        $listOfUsers=$user_ids;

        return $listOfUsers;
   }
  //we will create list of unique values while checking already inserted list of inserted numbers
  //number of insert elements equals number or non assigned values
  private function createListOfUniqueValues(mixed $user_ids, mixed $already_inserted):mixed{
    $numberOfInsertElements=self::numberOfElementsInList($user_ids);
    $listOfUniquRandomNumbersForInsert=array();
    $faker=self::initFaker();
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
                    $listOfUniquRandomNumbersForInsert[]=$generateNumber;
                    break;
                 }
          }
      }

    return $listOfUniquRandomNumbersForInsert;
  }
  //function for create inbox messages and random folders
  //depending on unique number list and unassigned list of user ids
  //return list of folders and list of inbox messages
  private function processUniqueAndUnassignedLists(mixed $uniqueNumberList, mixed $unassignedUserIds, string $mark_of_assignment, int $numberOfInsertElements):mixed{

    $folders=array();
    $msgs=array();

    foreach ($uniqueNumberList as $value) {
        $randomNumber=$value;
        $mark_of_assignment=$mark_of_assignment;

        foreach ($unassignedUserIds as $key => $value2) {
            $user_assigned=$value2["id"];
            //remove already set users from the list
            unset($unassignedUserIds[$key]);
            break;
        }
        //safeguard for not inserting into database empty values just in case
        if(!empty($randomNumber) && !empty($mark_of_assignment) || empty($user_assigned)){
            $folders[]=self::createRandomFolderData($mark_of_assignment,$user_assigned,null,null);
        }
        if($numberOfInsertElements<11){
              //next id of inserted folder need to create url
             $nextFolderId=RandomFolderNumber::max('id');
             $msgs[]=self::createMessageData(
                'Genrated random folder number',
                "To update your folder name, go to this url:<br>"."<a  href='".$this->app_url."/".$this->prefix.$nextFolderId."/settings' class='text-blue-700'>".$randomNumber."</a>",
                1,
                $user_assigned
             );
        }else{
                  //next id of inserted folder need to create url
                 $nextFolderId=RandomFolderNumber::max('id');
                 $msgs[]=self::createMessageData(
                 'Genrated random folder number',
                "To update your folder name, go to this url:<br>"."<a  href='".$this->app_url."/".$this->prefix.$nextFolderId."/settings' class='text-blue-700'>".$randomNumber."</a>",
                self::getRandomAdminId(),
                $user_assigned
                 );
        }

    }
    return [$folders,$msgs];

  }

  //this function will generate random folder within user registration
  //and will send message for user message
  public function generateRandomFolderWithinRegistration(User $user){
        $message="";
        $folder=self::createRandomFolderData('a',$user->id,null,null);
        //if folder already exists regenerate again
        if(self::checkForUniqueValuesForFolders($folder)===true){
            do{
             $folder=self::createRandomFolderData('a',$user->id,null,null);

            }while(self::checkForUniqueValuesForFolders($folder)===true);
          //otherwise send message to user
        }else{
            $message=self::createMessageData("Generated random folder","You got generated random folder. Check settings.",env("MAIN_ADMIN_ID"),$user->id);
        }

        //if message is not null
        //first insert data into settings
        //new folder values are generated folders
        if($message!=""){
            //save random folder
            RandomFolderNumber::create([
                "random_number"=>$folder[0]["random_number"],
                //when user choose to update folder update will be performed
                "mark_of_assignment"=>"u",
                "user_assigned"=>$folder[0]["user_assigned"]
            ]);
            //create settings for user
            Settings::create(
                [
                    "user_of_setting"=>$user->id,
                    "default_picture_upload_folder"=>"uploads/".$user->id,
                    "new_picture_upload_folder"=>"uploads/".$folder[0]["random_number"],
                    "default_file_upload_folder"=>"uploads/".$user->id,
                    "new_file_upload_folder"=>"uploads/".$folder[0]["random_number"],
                    "confirm_picture_folder_update"=>0,
                    "confirm_file_upload_folder"=>0
                ]
            );
            //send inbox message
            //next id of inserted folder need to create url
             $nextFolderId=RandomFolderNumber::max('id');
            Inbox::create([
                "subject"=>$message[0]["subject"],   
                "message"=>"To update your folder name, go to this url:<br>"."<a  href='".$this->app_url."/".$this->prefix.$nextFolderId."/settings' class='text-blue-700'>".$folder[0]["random_number"]."</a>",
                "sender"=>$message[0]["sender"],
                "receiver"=>$message[0]["receiver"],
                "message_sent"=>now(),
            ]);

        }


  }

  private function checkForUniqueValuesForFolders(mixed $generatedFolder):bool{

      $alreadyExists=false;
      $alreadyInsertedData=$this->already_inserted;
      foreach ($alreadyInsertedData as $value) {
         if($generatedFolder[0]["random_number"]===$value["random_number"]){
            $alreadyExists=true;
            break;
         }
      }
      return $alreadyExists;
  }

}
