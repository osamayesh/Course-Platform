<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_email',
        'phone_number',
        'message',
        'issue_related_to',
        'status'
    ];

    /**
     * Get the issue types for dropdown
     */
    public static function getIssueTypes(): array
    {
        return [
            'course_structure' => 'Course Structure',
            'payment' => 'Payment',
            'other' => 'Other'
        ];
    }

    /**
     * Get formatted issue type
     */
    public function getFormattedIssueTypeAttribute(): string
    {
        $types = self::getIssueTypes();
        return $types[$this->issue_related_to] ?? 'Other';
    }

    /**
     * Scope for new messages
     */
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    /**
     * Scope for read messages
     */
    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    /**
     * Scope by issue type
     */
    public function scopeByIssueType($query, $type)
    {
        return $query->where('issue_related_to', $type);
    }

    /**
     * Mark as read
     */
    public function markAsRead()
    {
        $this->update(['status' => 'read']);
    }

    /**
     * Mark as responded
     */
    public function markAsResponded()
    {
        $this->update(['status' => 'responded']);
    }
} 