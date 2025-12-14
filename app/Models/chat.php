<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class chat extends Model
{
    /** @use HasFactory<\Database\Factories\ChatFactory> */
    use HasFactory;
    protected $fillable = [
        "request",
        "response",
        "date"
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
