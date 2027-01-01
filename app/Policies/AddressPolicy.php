<?php

namespace App\Policies;

use App\Models\Address;
use App\Models\User;

/**
 * Only the abilities the app actually checks are declared. Gate denies any
 * ability a policy does not define, so the rest need no method to stay shut.
 */
class AddressPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Address $address): bool
    {
        return $address->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Address $address): bool
    {
        return $this->update($user, $address);
    }
}
