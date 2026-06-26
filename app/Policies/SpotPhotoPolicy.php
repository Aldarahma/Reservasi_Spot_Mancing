<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SpotPhoto;
use Illuminate\Auth\Access\HandlesAuthorization;

class SpotPhotoPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SpotPhoto');
    }

    public function view(AuthUser $authUser, SpotPhoto $spotPhoto): bool
    {
        return $authUser->can('View:SpotPhoto');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SpotPhoto');
    }

    public function update(AuthUser $authUser, SpotPhoto $spotPhoto): bool
    {
        return $authUser->can('Update:SpotPhoto');
    }

    public function delete(AuthUser $authUser, SpotPhoto $spotPhoto): bool
    {
        return $authUser->can('Delete:SpotPhoto');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:SpotPhoto');
    }

    public function restore(AuthUser $authUser, SpotPhoto $spotPhoto): bool
    {
        return $authUser->can('Restore:SpotPhoto');
    }

    public function forceDelete(AuthUser $authUser, SpotPhoto $spotPhoto): bool
    {
        return $authUser->can('ForceDelete:SpotPhoto');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SpotPhoto');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SpotPhoto');
    }

    public function replicate(AuthUser $authUser, SpotPhoto $spotPhoto): bool
    {
        return $authUser->can('Replicate:SpotPhoto');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SpotPhoto');
    }

}