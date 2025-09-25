<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use SoftDeletes;
    public $incrementing = false;
    protected $primaryKey = 'CategoryUUID';
    protected $keyType = 'string';
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'modified_at';

    protected $fillable = [
        'CategoryUUID',
        'Category',
        'Tags',
        'status',
        'news_id',
        'InsertPersonId',
        'ModifyPersonId'
    ];

    protected $casts = [
        'Category' => 'string',
        'Tags' => 'string'
    ];

    public function news(){
        return $this->hasMany(News::class, 'news_id', 'news_id');
    }

     public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->CategoryUUID = Str::uuid();
        });
    }
}
