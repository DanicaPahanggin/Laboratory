<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ShowUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:show';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display all users in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();
        
        $this->info('Total users: ' . $users->count());
        $this->info('');
        $this->info('Users:');
        $this->info('=======');
        
        foreach ($users as $user) {
            $this->line('- ' . $user->name . ' (' . $user->email . ')');
        }
    }
}