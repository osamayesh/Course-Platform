<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin {email=admin@example.com} {name=Admin User} {password=password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $name = $this->argument('name');
        $password = $this->argument('password');
        
        // Check if user already exists
        $user = User::where('email', $email)->first();
        
        if ($user) {
            // Update existing user to admin
            $user->role = 'admin';
            $user->save();
            $this->info("User {$email} already exists. Updated role to admin.");
        } else {
            // Create new admin user
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'role' => 'admin',
            ]);
            $this->info("Admin user {$email} created successfully.");
        }
        
        return 0;
    }
}
