<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Proposal;

class ProposalStatusChanged extends Notification
{
    use Queueable;

    public function __construct(public Proposal $proposal, public string $previousStatus)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Proposta atualizada',
            'message' => "A proposta \"{$this->proposal->title}\" mudou de situação.",
            'proposal_id' => $this->proposal->id,
            'proposal_status' => $this->proposal->status,
            'previous_status' => $this->previousStatus,
        ];
    }
}
