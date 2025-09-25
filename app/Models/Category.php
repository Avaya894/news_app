<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class category extends Model
{
    use SoftDeletes;
    public $incrementing = false;
    protected $primaryKey = 'category_id';
    protected $keyType = 'string';
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'modified_at';

    protected $fillable = [
        'category_id',
        'category',
        'tags',
        'status',
        'news_id',
        'InsertPersonId',
        'ModifyPersonId'
    ];

    protected $casts = [
        'category' => 'string',
        'tags' => 'string'
    ];

    public function news(){
        return $this->hasMany(News::class, 'news_id', 'news_id');
    }

     public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->category_id = Str::uuid();
        });
    }
}
