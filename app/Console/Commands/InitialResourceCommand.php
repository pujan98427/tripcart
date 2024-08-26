<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\InitialResourceCreatorService;
use Illuminate\Console\Command;

class InitialResourceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:initial-resource-command {email}';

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
        $email = $this->argument('email');
        if ($user = User::where('email', $email)->first()) {
            InitialResourceCreatorService::initialResourceCreate($user);
        }
    }
}
