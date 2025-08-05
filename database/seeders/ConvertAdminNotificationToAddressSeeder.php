<?php

namespace Database\Seeders;

use App\Models\CustomFormSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConvertAdminNotificationToAddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Get all records
        $settings = CustomFormSetting::all();

        $count = 0;
        foreach ($settings as $setting) {
            $originalValue = $setting->admin_notification_to_address;

            // Skip if it's already a JSON array (optional safety check)
            if ($this->isJsonArray($originalValue)) {
                continue;
            }

            // Convert to JSON array with the original string as index 0
            $newValue = json_encode([$originalValue]);

            // Update the record
            $setting->admin_notification_to_address = $newValue;
            $setting->save();
            $count++;
        }
        $this->command->info("Converted admin notification to address. $count on customform settings updated.");
    }

    private function isJsonArray($value)
    {
        if (is_null($value)) return false;
        $decoded = json_decode($value, true);
        return is_array($decoded);
    }
}
