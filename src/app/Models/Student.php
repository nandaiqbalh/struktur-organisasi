<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'name'
    ];

    // 🔥 WAJIB ADA
    public function membership()
    {
        return $this->hasOne(Membership::class);
    }
}
