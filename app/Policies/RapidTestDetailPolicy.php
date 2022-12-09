<?php

namespace App\Policies;

use App\Models\RapidTestDetail;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RapidTestDetailPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\RapidTestDetail  $rapidTestDetail
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, RapidTestDetail $rapidTestDetail)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\RapidTestDetail  $rapidTestDetail
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, RapidTestDetail $rapidTestDetail)
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\RapidTestDetail  $rapidTestDetail
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, RapidTestDetail $rapidTestDetail)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\RapidTestDetail  $rapidTestDetail
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, RapidTestDetail $rapidTestDetail)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\RapidTestDetail  $rapidTestDetail
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, RapidTestDetail $rapidTestDetail)
    {
        //
    }
}
