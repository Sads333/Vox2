<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetVote extends Model
{
    protected $fillable = ['user_id', 'budget_project_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(BudgetProject::class, 'budget_project_id');
    }
}
