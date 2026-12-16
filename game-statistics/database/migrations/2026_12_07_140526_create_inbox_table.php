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
        Schema::create('inbox', function (Blueprint $table) {
            $table->id();
            $table->string("subject");
            $table->text("message");
            $table->foreignId("sender")->constrained("users")->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId("receiver")->constrained("users")->cascadeOnDelete()->cascadeOnUpdate();
            $table->dateTime("message_sent");
            //date of message received s
            $table->dateTime("message_received")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inbox');
    }
};
