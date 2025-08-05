<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use App\models\Employee; 

class User_Adresses extends Model
{
    //
    protected $table = 'user_adresses';
    protected $primaryKey = 'address_id';

    protected $fillable = ['user_id', 'address', 'city', 'state', 'zip_code'];
    public $timestamps = true;

    public function employee()
    {
       return $this->belongsTo(Employee::class, 'emp_id', 'empid'); 
    }
}
