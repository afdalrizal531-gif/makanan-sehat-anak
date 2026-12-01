<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vegetable extends Model
{
    protected $table = 'vegetables';

    protected $fillable = [
        'name',
        'emoji',
        'image',
        'summary',
        'benefit1',
        'benefit2',
        'benefit3',
        'serving',
    ];
}