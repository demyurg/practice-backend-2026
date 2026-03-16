<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'options',
        'created_by',
        'is_active',
        'expires_at'
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
        'expires_at' => 'datetime'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function getResultsAttribute()
    {
        $totalVotes = $this->votes()->count();
        $options = $this->options;
        $results = [];

        foreach ($options as $index => $option) {
            $votes = $this->votes()->where('option_index', $index)->count();
            $percentage = $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 2) : 0;
            
            $results[] = [
                'option' => $option,
                'votes' => $votes,
                'percentage' => $percentage
            ];
        }

        return [
            'total_votes' => $totalVotes,
            'results' => $results
        ];
    }
}