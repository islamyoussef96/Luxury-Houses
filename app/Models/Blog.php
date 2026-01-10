<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    //
    protected $fillable = [
        'Title',
        'Description',
        'Image',
        'AdminApproval'
    ];
    protected $table = 'blogs';
}
