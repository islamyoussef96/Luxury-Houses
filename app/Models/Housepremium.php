<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Housepremium extends Model
{
    //
    protected $table = 'housepremium';
    protected $fillable = [
        'housedata_id',
        'Top_Position',
        'Last_Minutes',
        'Top_Position_Admin_Approval',
        'Last_Minutes_Admin_Approval',
        'Mark_As_Read',
    ];

    public function housedata()
    {
        return $this->belongsTo(Housedata::class, 'housedata_id');
    }
}
