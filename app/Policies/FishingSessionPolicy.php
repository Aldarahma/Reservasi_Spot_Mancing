<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FishingSession;
use Illuminate\Auth\Access\HandlesAuthorization;

class FishingSessionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FishingSession');
    }

    public function view(AuthUser $authUser, FishingSession $fishingSession): bool
    {
        return $authUser->can('View:FishingSession');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FishingSession');
    }

    public function update(AuthUser $authUser, FishingSession $fishingSession): bool
    {
        return $authUser->can('Update:FishingSession');
    }

    public function delete(AuthUser $authUser, FishingSession $fishingSession): bool
    {
        return $authUser->can('Delete:FishingSession');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FishingSession');
    }

    public function restore(AuthUser $authUser, FishingSession $fishingSession): bool
    {
        return $authUser->can('Restore:FishingSession');
    }

    public function forceDelete(AuthUser $authUser, FishingSession $fishingSession): bool
    {
        return $authUser->can('ForceDelete:FishingSession');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FishingSession');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FishingSession');
    }

    public function replicate(AuthUser $authUser, FishingSession $fishingSession): bool
    {
        return $authUser->can('Replicate:FishingSession');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FishingSession');
    }

}