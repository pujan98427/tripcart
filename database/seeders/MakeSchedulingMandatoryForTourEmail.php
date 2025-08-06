<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MakeSchedulingMandatoryForTourEmail extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Define the target slugs
            $targetSlugs = ['tour-reminder', 'ask-review', 'post-tour-email'];
            
            // Check if the table exists
            if (!DB::getSchemaBuilder()->hasTable('email_sequence_emails')) {
                $this->command->warn('Table email_sequence_emails does not exist. Skipping seeder.');
                return;
            }
            
            // Update only specific email notifications to make scheduling mandatory
            $affectedRows = DB::table('email_sequence_emails')
                ->whereIn('slug', $targetSlugs)
                ->where('is_scheduled', false)
                ->update([
                    'is_scheduled' => true,
                    'trigger_timing' => DB::raw("COALESCE(NULLIF(trigger_timing, ''), 'After Booked Date')"),
                    'trigger_duration' => DB::raw("COALESCE(NULLIF(TRIM(trigger_duration), ''), '1')"), 
                    'trigger_unit' => DB::raw("COALESCE(NULLIF(TRIM(trigger_unit), ''), 'minute')")
                ]);
                
            $this->command->info("Updated {$affectedRows} email sequence records to make scheduling mandatory.");
            
        } catch (\Exception $e) {
            $this->command->error('Failed to update email sequence emails: ' . $e->getMessage());
            throw $e;
        }
    }
}
