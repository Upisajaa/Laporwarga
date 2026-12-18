<?php

namespace App\Policies;

use App\Models\ComplaintAssignment;
use App\Models\User;

class ComplaintAssignmentPolicy
{
    public function updateProgress(User $user, ComplaintAssignment $assignment): bool
    {
        return $this->isCurrentActiveAssignment($user, $assignment);
    }

    public function uploadDocument(User $user, ComplaintAssignment $assignment): bool
    {
        return $this->isCurrentActiveAssignment($user, $assignment);
    }

    private function isCurrentActiveAssignment(User $user, ComplaintAssignment $assignment): bool
    {
        if (
            $user->role !== 'petugas'
            || ! $user->is_active
            || (int) $assignment->officer_id !== (int) $user->getKey()
            || ! in_array($assignment->status, ComplaintAssignment::ACTIVE_STATUSES, true)
        ) {
            return false;
        }

        $currentAssignmentId = ComplaintAssignment::query()
            ->where('complaint_id', $assignment->complaint_id)
            ->orderByDesc('assigned_at')
            ->orderByDesc('id')
            ->value('id');

        return $currentAssignmentId !== null && (int) $currentAssignmentId === (int) $assignment->getKey();
    }
}
