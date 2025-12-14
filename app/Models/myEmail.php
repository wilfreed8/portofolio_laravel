<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class myEmail extends Model
{
    /** @use HasFactory<\Database\Factories\MyEmailFactory> */
    use HasFactory;
    protected $fillable = [
        "name",
        "email",
        "message"
    ];

    public function user(){
        return $this->belongsTo(User::class) ;
    }
}
