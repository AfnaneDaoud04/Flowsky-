<?php

namespace App\Events;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MemberRemoved
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Project $project,
        public User $member,       // la personne qui quitte / est retirée
        public ?User $removedBy = null, // null si départ volontaire
    ) {
    }
}