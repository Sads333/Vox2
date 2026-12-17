<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

    protected $fillable = ['proposal_id', 'user_id', 'parent_id', 'body', 'hidden'];

    protected function casts(): array
    {
        return ['hidden' => 'boolean'];
    }

    public function proposal() { return $this->belongsTo(Proposal::class); }
    public function author() { return $this->belongsTo(User::class, 'user_id'); }
    public function parent() { return $this->belongsTo(Comment::class, 'parent_id'); }
    public function replies() { return $this->hasMany(Comment::class, 'parent_id')->latest(); }
    public function reports() { return $this->hasMany(Report::class); }
}
