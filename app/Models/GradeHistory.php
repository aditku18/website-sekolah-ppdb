<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeHistory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'old_score' => 'decimal:2',
        'new_score' => 'decimal:2',
    ];

    public function gradeEntry()
    {
        return $this->belongsTo(GradeEntry::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function scopeByGradeEntry($query, $gradeEntryId)
    {
        return $query->where('grade_entry_id', $gradeEntryId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('changed_by', $userId);
    }

    public function getChangeAmountAttribute()
    {
        return $this->new_score - $this->old_score;
    }

    public function getChangeTypeAttribute()
    {
        $change = $this->change_amount;
        
        if ($change > 0) {
            return 'increase';
        } elseif ($change < 0) {
            return 'decrease';
        }
        
        return 'no_change';
    }

    public function getChangeDisplayAttribute()
    {
        $change = $this->change_amount;
        $prefix = $change >= 0 ? '+' : '';
        
        return "{$prefix}{$change}";
    }
}
