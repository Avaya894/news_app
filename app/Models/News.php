<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $primaryKey = 'NewsUUID';
    public $incrementing = false;
    public $timestamps = true; // no InsertDate/ModifyDate in your schema
    protected $keyType = 'string';

    const CREATED_AT = 'InsertDate';
    const UPDATED_AT = 'ModifyDate';

    protected $fillable = [
        'Title',
        'Description',
        'Status',
        'InsertPersonId',
        'ModifyPersonId',
        'UserUUID',
        'CategoryUUID',
        'Publish'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'UserUUID', 'UserUUID');
    }

    public function comments() {
        return $this->hasMany(Comment::class, 'NewsUUID', 'NewsUUID');
    }
    
    public function category(){
        return $this->belongsTo(Category::class, 'CategoryUUID', 'CategoryUUID');
    }

    public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->NewsUUID = Str::uuid();
        });
    }
}
