<?php

namespace Database\Factories;

use App\Models\Settings;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Settings>
 */
class SettingsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_of_setting"=>1,
            "default_picture_upload_folder"=>"uploads/1",
            "new_picture_upload_folder"=>"uploads/600079896",
            "default_file_upload_folder"=>"uploads/1",
            "new_file_upload_folder"=>"uploads/600079896",
            "confirm_picture_folder_update"=>0,
            "confirm_file_upload_folder"=>0
        ];
    }
}
