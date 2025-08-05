<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use App\models\Employee; 

class Orders extends Model
{
    //
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    protected $fillable = ['empid', 'product_name', 'quantity', 'price', 'status'];
    public $timestamps = true;

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'empid', 'empid');
    }
    public function getStatusAttribute() 
    {
        return $this->attributes['status'] == 1 ? 'placed' : 'delivered';
    }
    protected $appends = ['status'];

   
}