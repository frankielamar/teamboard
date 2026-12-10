<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'category', 'file_path', 'original_name'];

    public const CATEGORIES = ['General', 'Policy', 'HR', 'Finance', 'IT', 'Training'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
