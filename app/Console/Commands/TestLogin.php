<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TestLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-login {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test user login authentication';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email') ?? 'admin@example.com';
        
        $this->info("Testing login for: {$email}");
        
        // Check if user exists
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User not found!");
            $this->line('Available users:');
            User::pluck('email')->each(function($email) {
                $this->line("  - {$email}");
            });
            return 1;
        }
        
        $this->line("User found: {$user->name}");
        $this->line("Active: " . ($user->is_active ? 'Yes' : 'No'));
        
        // Test authentication
        $credentials = [
            'email' => $email,
            'password' => 'password'
        ];
        
        if (Auth::attempt($credentials)) {
            $this->info('✅ Login SUCCESSFUL!');
            Auth::logout(); // Logout for next test
            return 0;
        } else {
            $this->error('❌ Login FAILED!');
            return 1;
        }
    }
}
