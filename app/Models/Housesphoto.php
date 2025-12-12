<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Housesphoto extends Model
{
    //

    protected $fillable = [
        'housedata_id',
        'Photo',
        'PhotoDescription',
    ];
    protected $table = 'housesphoto';


    public function houseData(): BelongsTo
    {
        return $this->belongsTo(HouseData::class, 'housedata_id');
    }
}
