<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'category',
        'plan_tiers'
    ];

    protected $casts = [
        'plan_tiers' => 'array'
    ];

    /**
     * Get all course contents for this course
     */
    public function courseContents(): HasMany
    {
        return $this->hasMany(CourseContent::class);
    }

    /**
     * Check if a plan tier can access this course
     */
    public function isAccessibleByPlan(string $planTier): bool
    {
        if (empty($this->plan_tiers)) {
            return true; // If no tiers specified, accessible by all
        }

        return in_array($planTier, $this->plan_tiers);
    }

    /**
     * Get courses accessible by a specific plan tier
     */
    public static function getCoursesForPlan(string $planTier)
    {
        return self::where(function($query) use ($planTier) {
            $query->whereJsonContains('plan_tiers', $planTier)
                  ->orWhereNull('plan_tiers')
                  ->orWhere('plan_tiers', '[]');
        });
    }
} 