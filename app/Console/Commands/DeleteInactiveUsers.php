<?php

namespace App\Console\Commands;
use App\Models\Employee;

use Illuminate\Console\Command;

class DeleteInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:inactive-users';// You can also add arguments like 'delete:inactive-users {name?}' if you want to pass parameters

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command used to delete inactive users';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
       Employee::where('status',0)->delete();
    //    $name=$this->argument('name');
        //  $name=$this->ask('What is your name?');

        //  $password=$this->secret('What is your password?');
        
        // if($this->confirm("Are you sure you want to delete inactive users?")){
        //     dd("yes proced");
            // $deletedCount = Employee::where('status', 0)->delete();
            // $this->info("Deleted {$deletedCount} inactive users.");
        //  }

        // $this->info("Hello {$name}, welcome to the command line interface!");

        // $name=$this->anticipate("what is your name?",['thahira','anu']);
        // $this->info("Hello {$name}, welcome to the command line interface!");
        // $this->error("{$name} is not a valid name");
        // dd($name);
//         Employee::where('name',$name)->get();


        
        // if ($this->confirm('Do you really want to delete inactive users?')) {
        //     $deletedCount = Employee::where('status', 0)->delete();
        //     $this->info("Deleted {$deletedCount} inactive users.");
        // } else {
        //     $this->info('Operation cancelled.');
        // }



        // return 0; // Return 0 to indicate success
        // Employee::where('status',0)->restore();
 }
}