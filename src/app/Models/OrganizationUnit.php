<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationUnit extends Model
{
    protected $fillable = [
        'organization_id',
        'parent_id',
        'name',
        'level',
    ];

    // Relasi ke Organization (induk)
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    // Relasi ke parent unit
    public function parent()
    {
        return $this->belongsTo(OrganizationUnit::class, 'parent_id');
    }

    // Relasi ke child units
    public function children()
    {
        return $this->hasMany(OrganizationUnit::class, 'parent_id');
    }
}
