<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = ['name', 'code'];

    public function organizationUnits()
    {
        return $this->hasMany(OrganizationUnit::class);
    }
}

