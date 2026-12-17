<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetProject extends Model
{
    protected $fillable = ['title', 'description', 'estimated_cost', 'active'];

    protected function casts(): array
    {
        return ['estimated_cost' => 'decimal:2', 'active' => 'boolean'];
    }

    public function votes()
    {
        return $this->hasMany(BudgetVote::class);
    }
}
