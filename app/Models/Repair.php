<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    protected $fillable = [
        'customer_id',
        'vehicle_infor_id',
        'code',
        'state',
        'user_id',
        'receipt_date',
        'appointment_date',
        'total',
        'note',
        'service',
        'vehicle_condition',
        'customer_request',
        'created_at',
        'updated_at',
    ];
    public function Customer()
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }
    public function User()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function VehicleInfor()
    {
        return $this->belongsTo(VehicleInfor::class,'vehicle_infor_id');
    }
    public function repair_detail()
    {
        return $this->hasOne(RepairDetail::class,'repair_id');
    }
}
