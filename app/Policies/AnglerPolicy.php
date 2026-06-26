<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Angler;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnglerPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Angler');
    }

    public function view(AuthUser $authUser, Angler $angler): bool
    {
        return $authUser->can('View:Angler');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Angler');
    }

    public function update(AuthUser $authUser, Angler $angler): bool
    {
        return $authUser->can('Update:Angler');
    }

    public function delete(AuthUser $authUser, Angler $angler): bool
    {
        return $authUser->can('Delete:Angler');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Angler');
    }

    public function restore(AuthUser $authUser, Angler $angler): bool
    {
        return $authUser->can('Restore:Angler');
    }

    public function forceDelete(AuthUser $authUser, Angler $angler): bool
    {
        return $authUser->can('ForceDelete:Angler');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Angler');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Angler');
    }

    public function replicate(AuthUser $authUser, Angler $angler): bool
    {
        return $authUser->can('Replicate:Angler');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Angler');
    }

}