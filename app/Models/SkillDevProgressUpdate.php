<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class SkillDevProgressUpdate extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'developing_skill_id',
        'date',
        'entry_time',
        'watched_till_time',
        'watched_till_hours',
        'completed_hours_today',
        'completed_units_today',
        'remarks',
    ];

    public function skill()
    {
        return $this->belongsTo(DevelopingSkill::class, 'developing_skill_id');
    }

    protected static function booted()
    {
        static::saving(function ($progress_update) {
            $skill = $progress_update->skill;

            // --- Guard: must have a valid parent skill ---
            if (!$skill) {
                throw new \Exception("Associated DevelopingSkill not found for this progress update.");
            }

            // --- Define total units based on material type ---
            $total_units = match ($skill->study_material_type) {
                'Course' => $skill->total_modules ?? 0,
                'Documentation' => $skill->total_chapters ?? 0,
                'Video Playlist' => $skill->total_parts ?? 0,
                'Book' => $skill->total_pages ?? 0,
                'Single Video' => 1, // single video = 1 logical unit
                default => 0,
            };

            $total_hours = (float)($skill->total_duration_hours ?? 0);

            // --- For Single Video: calculate completed hours ---
            if ($skill->study_material_type === 'Single Video' && $progress_update->watched_till_time) {
                $progress_update->watched_till_hours = DevelopingSkill::timeToHours($progress_update->watched_till_time);

                // Fetch only previous entries safely (exclude current unsaved model)
                $previous = self::where('developing_skill_id', $progress_update->developing_skill_id)
                    ->where('id', '<', $progress_update->id ?? PHP_INT_MAX)
                    ->orderByDesc('id')
                    ->first();

                $previous_hours = (float)($previous?->watched_till_hours ?? 0);
                $progress_update->completed_hours_today = max(0, $progress_update->watched_till_hours - $previous_hours);

                if ($progress_update->completed_hours_today > $total_hours) {
                    throw new \Exception("Completed hours exceed total video duration.");
                }
            } else {
                // --- For other materials: track completed units ---
                $progress_update->completed_units_today = max(0, $progress_update->completed_units_today ?? 0);

                if ($progress_update->completed_units_today > $total_units) {
                    throw new \Exception("Completed units exceed remaining units.");
                }
            }
        });

        // --- After save: recalculate total skill progress safely ---
        static::saved(function ($progress_update) {
            $progress_update->skill?->recalculateProgress();
        });
    }
}
