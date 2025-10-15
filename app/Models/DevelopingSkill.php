<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Validation\Rule;

class DevelopingSkill extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'status',
        'progress',
        'study_material_type',
        'total_modules',
        'total_chapters',
        'total_parts',
        'total_pages',
        'total_duration_time',
        'total_duration_hours',
        'resource_link',
    ];

    protected $casts = [
        'total_modules' => 'integer',
        'total_chapters' => 'integer',
        'total_parts' => 'integer',
        'total_pages' => 'integer',
        'total_duration_hours' => 'float',
        'progress' => 'float',
    ];

    /**
     * Model validation rules
     */
    protected array $rules = [
        'study_material_type' => ['required', Rule::in(['Course', 'Book', 'Documentation', 'Video Playlist', 'Single Video'])],
        'total_modules' => ['required_if:study_material_type,Course', 'integer', 'min:1'],
        'total_chapters' => ['required_if:study_material_type,Documentation', 'integer', 'min:1'],
        'total_pages' => ['required_if:study_material_type,Book', 'integer', 'min:1'],
        'total_parts' => ['required_if:study_material_type,Video Playlist', 'integer', 'min:1'],
        'total_duration_hours' => ['required_if:study_material_type,Single Video', 'numeric', 'min:0.01'],
    ];

    // === Relationships ===
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function progressUpdates()
    {
        return $this->hasMany(SkillDevProgressUpdate::class, 'developing_skill_id');
    }

    // === Utility: Convert HH:MM:SS → decimal hours ===
    public static function timeToHours(?string $timeString): float
    {
        if (!$timeString) return 0;
        
        // Support 24-hour+ videos safely (e.g. "36:12:55")
        $parts = explode(':', $timeString);
        [$hours, $minutes, $seconds] = array_pad($parts, 3, 0);

        return round(((int)$hours) + ((int)$minutes / 60) + ((int)$seconds / 3600), 2);
    }

    // === Dynamic total units/hours based on type ===
    public function totalUnits(): float
    {
        return match ($this->study_material_type) {
            'Course' => $this->total_modules ?? 0,
            'Documentation' => $this->total_chapters ?? 0,
            'Video Playlist' => $this->total_parts ?? 0,
            'Book' => $this->total_pages ?? 0,
            'Single Video' => $this->total_duration_hours ?? 0,
            default => 0,
        };
    }

    protected static function booted()
    {
        static::saving(function ($skill) {
            // Auto-convert duration time → hours if Single Video
            if (
                $skill->study_material_type === 'Single Video'
                && $skill->isDirty('total_duration_time')
                && $skill->total_duration_time
            ) {
                $skill->total_duration_hours = self::timeToHours($skill->total_duration_time);
            }
        });
    }

    // === Auto progress recalculation ===
    public function recalculateProgress(): void
    {
        $total = $this->totalUnits();

        if ($total <= 0) {
            $this->updateQuietly([
                'progress' => 0,
                'status' => 'Not Started',
            ]);
            return;
        }

        // Sum completed units/hours
        $completed = $this->study_material_type === 'Single Video'
            ? $this->progressUpdates()->sum('completed_hours_today')
            : $this->progressUpdates()->sum('completed_units_today');

        $progress = floor(min(($completed / $total) * 100, 100) * 100) / 100;

        $this->updateQuietly([
            'progress' => $progress,
            'status' => $progress >= 100
                ? 'Completed'
                : ($progress > 0 ? 'In Progress' : 'Not Started'),
        ]);
    }
}
