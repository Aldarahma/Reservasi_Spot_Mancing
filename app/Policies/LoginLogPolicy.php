<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\LoginLog;
use Illuminate\Auth\Access\HandlesAuthorization;

class LoginLogPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LoginLog');
    }

    public function view(AuthUser $authUser, LoginLog $loginLog): bool
    {
        return $authUser->can('View:LoginLog');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LoginLog');
    }

    public function update(AuthUser $authUser, LoginLog $loginLog): bool
    {
        return $authUser->can('Update:LoginLog');
    }

    public function delete(AuthUser $authUser, LoginLog $loginLog): bool
    {
        return $authUser->can('Delete:LoginLog');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LoginLog');
    }

    public function restore(AuthUser $authUser, LoginLog $loginLog): bool
    {
        return $authUser->can('Restore:LoginLog');
    }

    public function forceDelete(AuthUser $authUser, LoginLog $loginLog): bool
    {
        return $authUser->can('ForceDelete:LoginLog');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:LoginLog');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:LoginLog');
    }

    public function replicate(AuthUser $authUser, LoginLog $loginLog): bool
    {
        return $authUser->can('Replicate:LoginLog');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:LoginLog');
    }

}