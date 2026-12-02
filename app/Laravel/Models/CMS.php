<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Model;


class CMS extends Model
{

    protected $table = 'cms';

    protected $fillable = [
        'page',
        'section',
        'content',
    ];
}
