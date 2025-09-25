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

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'modified_at';

    protected $fillable = [
        'news_id',
        'user_id',
        'description',
        'status',
        'InsertPersonId',
        'ModifyPersonId'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function news() {
        return $this->belongsTo(News::class, 'news_id', 'news_id');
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
