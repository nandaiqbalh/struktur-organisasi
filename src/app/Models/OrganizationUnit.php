<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationUnit extends Model
{
    protected $fillable = [
        'organization_id',
        'parent_id',
        'name',
        'level',
    ];

    /**
     * Relasi ke Organization (Induk).
     * 
     * @return BelongsTo
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Relasi ke parent unit (self-referencing).
     * 
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(OrganizationUnit::class, 'parent_id');
    }

    /**
     * Relasi ke child units.
     * 
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(OrganizationUnit::class, 'parent_id')->with('children');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function childrenRecursive()
{
    return $this->children()->with('childrenRecursive', 'memberships.student', 'memberships.position');
}


    /**
     * Scope untuk memfilter unit berdasarkan organisasi.
     * 
     * @param $query
     * @param $organizationId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByOrganization($query, $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    /**
     * Cek apakah unit ini sudah digunakan di organisasi lain.
     * 
     * @param $organizationId
     * @return bool
     */
    public function isUsedInOtherOrganization($organizationId): bool
    {
        return OrganizationUnit::where('parent_id', $this->id)
            ->where('organization_id', '!=', $organizationId)
            ->exists();
    }

    /**
     * Automatisasi level berdasarkan parent.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($unit) {
            self::calculateAndSetLevel($unit);
        });

        static::updating(function ($unit) {
            self::calculateAndSetLevel($unit);
            
            // Jika ada perubahan parent, update level semua children
            if ($unit->isDirty('parent_id')) {
                self::updateChildrenLevel($unit);
            }
        });
    }

    /**
     * Hitung dan set level unit.
     */
    private static function calculateAndSetLevel($unit)
    {
        // Jika parent_id kosong, set level ke 1 (top level)
        if (is_null($unit->parent_id)) {
            $unit->level = 1;
        } else {
            // Set level sesuai parent
            $parent = OrganizationUnit::find($unit->parent_id);
            $unit->level = $parent ? $parent->level + 1 : 1;
        }
    }

    /**
     * Update level untuk semua children secara recursive.
     */
    private static function updateChildrenLevel($parentUnit)
    {
        $children = OrganizationUnit::where('parent_id', $parentUnit->id)->get();
        
        foreach ($children as $child) {
            $child->level = $parentUnit->level + 1;
            $child->save();
            
            // Update children dari child ini juga
            self::updateChildrenLevel($child);
        }
    }
}