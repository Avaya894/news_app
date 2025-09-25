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
    protected $primaryKey = 'news_id';
    public $incrementing = false;
    public $timestamps = true; // no created_at/modified_at in your schema
    protected $keyType = 'string';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'modified_at';

    protected $fillable = [
        'title',
        'description',
        'status',
        'InsertPersonId',
        'ModifyPersonId',
        'user_id',
        'CategoryUUID',
        'publish'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function comments() {
        return $this->hasMany(Comment::class, 'news_id', 'news_id');
    }
    
    public function category(){
        return $this->belongsTo(Category::class, 'CategoryUUID', 'CategoryUUID');
    }

    public static function boot()
    {
        parent::boot();

        // Run before a model is created
        static::creating(function ($model) {
            $model->news_id = Str::uuid();
        });
    }
}
