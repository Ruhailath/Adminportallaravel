<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\models\User_Adresses; // Assuming you have a user_address model

class Employee extends Model
{
     use softDeletes;
    //table name
    protected $table='employees';
    //primary key
    protected $primaryKey = 'empid';
    //fillable columns
    protected $fillable = [
        'name', 'dob', 'email','status',
    ];
    //timestamp
    public $timestamp=true;

    protected $hidden=['empid'];//hidding employee when fetching
  
      /**
     * Scope a query to only include active users.(local scope)
     */
    public function scopeActive($query){
         return $query->where('status',1);
    }
    public function getDobAttribute($value)
    {
        return date('d-M-Y',strtotime($value));
    }
     protected $dates=['dob']; //changing date string to date

    // public function getDobFormattedAttribute() // method for append the formatted date with table
    // {
    //     return date('d-M-Y',strtotime($this->dob));
    // }

    public function getStatusTextAttribute(){
         return $this->status == 1 ? 'Active' : 'Inactive';
    }
//    protected $appends = ['dob_formatted','status_text'];
      protected $appends=['status_text'];

        public function user(){
               return $this->belongsTo('App\User');
        }


        public function address(){
        return $this->hasOne(User_Adresses::class, 'emp_id', 'empid');
        }

        public function orders(){
            return $this->hasMany(Orders::class, 'empid', 'empid');
        }
 }



