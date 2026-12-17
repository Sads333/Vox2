<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['reporter_id', 'comment_id', 'proposal_id', 'reason', 'details', 'status', 'reviewed_by', 'reviewed_at'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function reporter() { return $this->belongsTo(User::class, 'reporter_id'); }
    public function comment() { return $this->belongsTo(Comment::class); }
    public function proposal() { return $this->belongsTo(Proposal::class); }
}
