<?php

namespace App\Policies;

use App\Models\CartItem;
use App\Models\User;

/**
 * Only the abilities the app actually checks are declared. Gate denies any
 * ability a policy does not define, so the rest need no method to stay shut.
 */
class CartItemPolicy
{
    /**
     * Determine whether the user can update the model.
     *
     * A cart with no owner is a guest cart, so the comparison stays strict to
     * stop a signed-in user from matching its null user_id.
     */
    public function update(User $user, CartItem $cartItem): bool
    {
        return $cartItem->cart?->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CartItem $cartItem): bool
    {
        return $this->update($user, $cartItem);
    }
}
