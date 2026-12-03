<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CMS extends Model
{
    use SoftDeletes;
    /**
     * Enable soft delete in table
     * @var boolean
     */

    protected $softDelete = true;

    protected $table = 'cms';

    protected $fillable = [
        'page',
        'section',
        'content',
    ];
}
