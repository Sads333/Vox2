<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalStatusHistory extends Model
{
    protected $fillable = ['proposal_id', 'changed_by', 'from_status', 'to_status', 'note'];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
