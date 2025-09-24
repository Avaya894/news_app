<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Comment extends Model
{
    use SoftDeletes;
    use HasFactory;
    public $incrementing = false;
    protected $primaryKey = 'CommentUUID';
    protected $keyType = 'string';

    public $timestamps = true;

    const CREATED_AT = 'InsertDate';
    const UPDATED_AT = 'ModifyDate';

    protected $fillable = [
        'NewsUUID',
        'UserUUID',
        'Description',
        'Status',
        'InsertPersonId',
        'ModifyPersonId'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'UserUUID', 'UserUUID');
    }

    public function news() {
        return $this->belongsTo(News::class, 'NewsUUID', 'NewsUUID');
    }

    public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->CommentUUID = Str::uuid();
        });
    }
}
