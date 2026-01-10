<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class HouseData extends Model
{
    //
    protected $fillable = [
        'Title',
        'SubTitle',
        'Price',
        'KeyWord',
        'City',
        'Address',
        'Postal_code',
        'Location',
        'Description',
        'NoOfGuests',
        'NoOfBedrooms',
        'NoOfBathrooms',
        'BedType',
        'WifiAvailable',
        'AirConditioning',
        'HeatedPrivatePool',
        'PrivatePool',
        'SoakingTub',
        'DogsAllowed',
        'Owner'
    ];
    protected $table = 'housedata';

    public function photos(): HasMany
    {
        return $this->hasMany(Housesphoto::class, 'housedata_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Housereservation::class, 'housedata_id');
    }
    public function datePrices(): HasMany
    {
        return $this->hasMany(Dateprice::class, 'housedata_id');
    }

    public function housepremium()
    {
        return $this->hasOne(Housepremium::class, 'housedata_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'Owner');
    }

}
