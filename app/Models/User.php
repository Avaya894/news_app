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
    protected $primaryKey = 'user_id';
    public $timestamps = true;
    protected $keyType = 'string';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'modified_at';

    protected $fillable = [
        'username',
        'password',
        'status',
        'role',
        'InsertPersonId',
        'ModifyPersonId',
    ];

    protected $hidden = ['password'];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }


    protected $casts = [
        'username' => 'string',
        'password' => 'hashed',
        'status' => 'string'
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'user_id');
    }

    public function news()
    {
        return $this->hasMany(News::class, 'user_id', 'user_id');
    }

    public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->user_id = Str::uuid();
        });
    }

    public function getAuthIdentifierName()
    {
        return $this->getKeyName();
    }

    public function getAuthpassword()
    {
        return $this->password;
    }

}

