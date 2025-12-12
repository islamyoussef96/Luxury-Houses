<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dateprice extends Model
{
    //
    protected $fillable = [
        'housedata_id',
        'start_date',
        'price',
    ];
    protected $table = 'dateprices';

    public function houseData()
    {
        return $this->belongsTo(HouseData::class, 'housedata_id');
    }
}
