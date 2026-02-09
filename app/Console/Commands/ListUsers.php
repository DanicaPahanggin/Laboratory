<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ListUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all users with their credentials';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== ALL USERS IN DATABASE ===');
        $this->line('Default password for all users: password');
        $this->newLine();
        
        $users = User::select('id', 'name', 'email', 'is_active')->orderBy('name')->get();
        
        $this->table(
            ['ID', 'Name', 'Email', 'Active'],
            $users->map(function ($user) {
                return [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->is_active ? 'Yes' : 'No'
                ];
            })->toArray()
        );
        
        $this->newLine();
        $this->info('Total users: ' . $users->count());
    }
}
