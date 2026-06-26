<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Spot;
use Illuminate\Auth\Access\HandlesAuthorization;

class SpotPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Spot');
    }

    public function view(AuthUser $authUser, Spot $spot): bool
    {
        return $authUser->can('View:Spot');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Spot');
    }

    public function update(AuthUser $authUser, Spot $spot): bool
    {
        return $authUser->can('Update:Spot');
    }

    public function delete(AuthUser $authUser, Spot $spot): bool
    {
        return $authUser->can('Delete:Spot');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Spot');
    }

    public function restore(AuthUser $authUser, Spot $spot): bool
    {
        return $authUser->can('Restore:Spot');
    }

    public function forceDelete(AuthUser $authUser, Spot $spot): bool
    {
        return $authUser->can('ForceDelete:Spot');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Spot');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Spot');
    }

    public function replicate(AuthUser $authUser, Spot $spot): bool
    {
        return $authUser->can('Replicate:Spot');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Spot');
    }

}