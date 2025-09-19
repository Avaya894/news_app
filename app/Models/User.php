<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory;
    public $incrementing = false;
    protected $primaryKey = 'UserUUID';
    public $timestamps = true;
    protected $keyType = 'string';
    const CREATED_AT = 'InsertDate';
    const UPDATED_AT = 'ModifyDate';

    protected $fillable = [
        'UserName',
        'Password',
        'Status',
        'InsertPersonId',
        'ModifyPersonId',
    ];

    protected $hidden = ['Password'];

    public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->UserUUID = Str::uuid();
        });
    }
}

