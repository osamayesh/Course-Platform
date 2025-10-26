<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListAllUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-all-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all users in the database using DB facade';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = DB::table('users')->get();
        
        if ($users->isEmpty()) {
            $this->info('No users found in the database.');
            return 0;
        }
        
        $headers = ['ID', 'Name', 'Email', 'Role'];
        $data = [];
        
        foreach ($users as $user) {
            $data[] = [
                $user->id,
                $user->name,
                $user->email,
                $user->role ?? 'NULL',
            ];
        }
        
        $this->table($headers, $data);
        $this->info('Total users: ' . $users->count());
        
        return 0;
    }
}
