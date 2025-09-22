<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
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
        'InsertPersonId',
        'ModifyPersonId'
    ];

     public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->CategoryUUID = Str::uuid();
        });
    }
}
