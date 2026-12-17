<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    /** @use HasFactory<\Database\Factories\ProposalFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'justification',
        'expected_benefits', 'image', 'anonymous', 'status',
        'voting_starts_at', 'voting_ends_at', 'administrative_note',
    ];

    protected function casts(): array
    {
        return [
            'anonymous' => 'boolean',
            'voting_starts_at' => 'datetime',
            'voting_ends_at' => 'datetime',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(ProposalStatusHistory::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'proposal_follows')->withTimestamps();
    }
}
