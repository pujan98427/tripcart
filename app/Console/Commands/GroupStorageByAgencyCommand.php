<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
class GroupStorageByAgencyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:group-storage-by-agency';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::whereNotNull('agency_id')->get(['id', 'agency_id']);
        $users->each(function ($user) {
            $userId = $user->id;
            $agencyId = $user->agency_id;
            // Check if user-{id}-gallery folder exists
            $userFolderName = "user-{$userId}-gallery";
            $userFolderPath = "public/{$userFolderName}";
        
            if (Storage::exists($userFolderPath)) {
                // Create agency-{agency_id} folder if it doesn't exist
                $agencyFolderName = "agency-{$agencyId}";
                $agencyFolderPath = "public/{$agencyFolderName}";
        
                if (!Storage::exists($agencyFolderPath)) {
                    Storage::makeDirectory($agencyFolderPath);
                }
                // Move user-{id}-gallery contents to agency-{agency_id}
                Storage::move($userFolderPath, "{$agencyFolderPath}/{$userFolderName}");
                echo "Moved folder {$userFolderName} to {$agencyFolderName}.\n";
            } else {
                echo "Folder {$userFolderName} does not exist.\n";
            }
        });
    }
}
