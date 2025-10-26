<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-admin {email=admin@ezyskills.com}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if an admin user exists and display details';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        // Check using Eloquent
        $user = User::where('email', $email)->first();
        
        if ($user) {
            $this->info("User found with Eloquent:");
            $this->table(
                ['ID', 'Name', 'Email', 'Role', 'Created At'],
                [[
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->created_at,
                ]]
            );
        } else {
            $this->error("User not found with Eloquent: {$email}");
        }
        
        // Check using DB facade
        $dbUser = DB::table('users')->where('email', $email)->first();
        
        if ($dbUser) {
            $this->info("User found with DB facade:");
            $this->table(
                ['ID', 'Name', 'Email', 'Role', 'Created At'],
                [[
                    $dbUser->id,
                    $dbUser->name,
                    $dbUser->email,
                    $dbUser->role ?? 'NULL',
                    $dbUser->created_at,
                ]]
            );
        } else {
            $this->error("User not found with DB facade: {$email}");
        }
        
        // Show all users with role = admin
        $adminUsers = User::where('role', 'admin')->get();
        
        if ($adminUsers->count() > 0) {
            $this->info("All admin users found with Eloquent:");
            $data = [];
            foreach ($adminUsers as $adminUser) {
                $data[] = [
                    $adminUser->id,
                    $adminUser->name,
                    $adminUser->email,
                    $adminUser->role,
                    $adminUser->created_at,
                ];
            }
            $this->table(['ID', 'Name', 'Email', 'Role', 'Created At'], $data);
        } else {
            $this->error("No admin users found with Eloquent");
        }
        
        return 0;
    }
}
