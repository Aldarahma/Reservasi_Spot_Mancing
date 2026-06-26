<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FacilityHoliday;
use Illuminate\Auth\Access\HandlesAuthorization;

class FacilityHolidayPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FacilityHoliday');
    }

    public function view(AuthUser $authUser, FacilityHoliday $facilityHoliday): bool
    {
        return $authUser->can('View:FacilityHoliday');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FacilityHoliday');
    }

    public function update(AuthUser $authUser, FacilityHoliday $facilityHoliday): bool
    {
        return $authUser->can('Update:FacilityHoliday');
    }

    public function delete(AuthUser $authUser, FacilityHoliday $facilityHoliday): bool
    {
        return $authUser->can('Delete:FacilityHoliday');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FacilityHoliday');
    }

    public function restore(AuthUser $authUser, FacilityHoliday $facilityHoliday): bool
    {
        return $authUser->can('Restore:FacilityHoliday');
    }

    public function forceDelete(AuthUser $authUser, FacilityHoliday $facilityHoliday): bool
    {
        return $authUser->can('ForceDelete:FacilityHoliday');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FacilityHoliday');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FacilityHoliday');
    }

    public function replicate(AuthUser $authUser, FacilityHoliday $facilityHoliday): bool
    {
        return $authUser->can('Replicate:FacilityHoliday');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FacilityHoliday');
    }

}