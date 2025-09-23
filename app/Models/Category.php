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
    const CREATED_AT = 'InsertDate';
    const UPDATED_AT = 'ModifyDate';

    protected $fillable = [
        'CategoryUUID',
        'Category',
        'Tags',
        'Status',
        'NewsUUID',
        'InsertPersonId',
        'ModifyPersonId'
    ];

    protected $casts = [
        'Category' => 'string',
        'Tags' => 'string'
    ];

    public function news(){
        return $this->hasMany(News::class, 'NewsUUID', 'NewsUUID');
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
