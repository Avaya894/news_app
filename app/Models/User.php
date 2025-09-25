<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use SoftDeletes;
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
        'role',
        'InsertPersonId',
        'ModifyPersonId',
    ];

    protected $hidden = ['Password'];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }


    protected $casts = [
        'UserName' => 'string',
        'Password' => 'hashed',
        'Status' => 'string'
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class, 'UserUUID', 'UserUUID');
    }

    public function news()
    {
        return $this->hasMany(News::class, 'UserUUID', 'UserUUID');
    }

    public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->UserUUID = Str::uuid();
        });
    }

    public function getAuthIdentifierName()
    {
        return $this->getKeyName();
    }

    public function getAuthPassword()
    {
        return $this->Password;
    }

}

