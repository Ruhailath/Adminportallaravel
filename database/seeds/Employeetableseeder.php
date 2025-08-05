<?php

use Illuminate\Database\Seeder;
use App\models\Employee;

class Employeetableseeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // employee::create([
        //     'name'=>'Ruhailath',
        //     'dob' => '1998-10-08',
        //     'email'=>'ruhailath@gmail.com'

        // ]);
          factory(App\models\employee::class, 10)->create();
    }
}
