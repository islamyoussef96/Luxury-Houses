<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Housereservation extends Model
{
    //

    protected $fillable = [
        'housedata_id',
        'First_Name',
        'Last_Name',
        'start_date',
        'end_date',
        'number_of_guests',
        'PhoneNumber',
        'Email',
        'Comments',
        'OwnerApproval',
        'AdminApproval',
    ];

    protected $table = 'housereservations';

    
    public function houseData()
    {
        return $this->belongsTo(HouseData::class, 'housedata_id');
    }
}
