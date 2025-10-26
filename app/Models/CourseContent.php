<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'about_the_course',
        'course_logo',
        'objectives',
        'course_content',
        'projects',
        'tools',
        'platforms',
        'highlight'
    ];

    protected $casts = [
        'tools' => 'array',
        'platforms' => 'array',
        'course_content' => 'array',
        'projects' => 'array'
    ];

    /**
     * Get the course that owns this content
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
} 