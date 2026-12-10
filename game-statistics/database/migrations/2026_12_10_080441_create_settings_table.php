<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            //user for which setting is being applied
            $table->foreignId("user_of_setting")->unique("uos_uq")->constrained("users")->cascadeOnDelete()->cascadeOnUpdate();
            //default picture upload folder
            $table->string("default_picture_upload_folder")->unique("dpuf_uq");
            //new picture upload folder can be null if it is null default will be used
            $table->string("new_picture_upload_folder")->unique("npuf_uq")->nullable();
            $table->string("default_file_upload_folder")->unique("dfuf_uq");
            $table->string("new_file_upload_folder")->unique("nfuf_uq")->nullable();
            //if confirm folder is true, default folder will be changed to new folder same for the file upload
            $table->boolean("confirm_picture_folder_update")->nullable();
            $table->boolean("confirm_file_upload_folder")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
