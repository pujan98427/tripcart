<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateEmailSequenceTimingTriggersSeeder extends Seeder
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
            
            $totalAffectedRows = 0;
            
            // Update "Before Tour Starting Date" to "before-the-tour-starts"
            $affectedRows = DB::table('email_sequence_emails')
                ->whereIn('slug', $targetSlugs)
                ->where('trigger_timing', 'Before Tour Starting Date')
                ->update(['trigger_timing' => 'before-the-tour-starts']);
                
            $totalAffectedRows += $affectedRows;
            if ($affectedRows > 0) {
                $this->command->info("Updated {$affectedRows} records: 'Before Tour Starting Date' → 'before-the-tour-starts'");
            }
            
            // Update "After Tour End Date" to "after-the-tour-ends"
            $affectedRows = DB::table('email_sequence_emails')
                ->whereIn('slug', $targetSlugs)
                ->where('trigger_timing', 'After Tour End Date')
                ->update(['trigger_timing' => 'after-the-tour-ends']);
                
            $totalAffectedRows += $affectedRows;
            if ($affectedRows > 0) {
                $this->command->info("Updated {$affectedRows} records: 'After Tour End Date' → 'after-the-tour-ends'");
            }
            
            // Update "After Booked Date" to "when-a-tour-is-booked"
            $affectedRows = DB::table('email_sequence_emails')
                ->whereIn('slug', $targetSlugs)
                ->where('trigger_timing', 'After Booked Date')
                ->update(['trigger_timing' => 'when-a-tour-is-booked']);
                
            $totalAffectedRows += $affectedRows;
            if ($affectedRows > 0) {
                $this->command->info("Updated {$affectedRows} records: 'After Booked Date' → 'when-a-tour-is-booked'");
            }
            
            if ($totalAffectedRows === 0) {
                $this->command->warn('No records found to update with the specified criteria.');
            } else {
                $this->command->info("Total updated records: {$totalAffectedRows}");
            }
            
        } catch (\Exception $e) {
            $this->command->error('Failed to update email sequence timing triggers: ' . $e->getMessage());
            throw $e;
        }
    }
}