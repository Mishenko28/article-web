<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'articles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'content',
        'category',
        'cover_image',
        'read_time',
        'is_active',
        'is_featured',
        'views',
        'directory',
        'path',
        'filename',
        'source',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that created within the model.
     *
     * @var array
     */
    protected $appends = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'views' => 'integer',
            'read_time' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo('App\Laravel\Models\User', 'user_id', 'id');
    }
}
