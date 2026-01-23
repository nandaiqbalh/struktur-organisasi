<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'organization_unit_id',
        'position_id',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function organizationUnit()
    {
        return $this->belongsTo(OrganizationUnit::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }
}
