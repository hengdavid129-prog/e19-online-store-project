<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * Only the abilities the app actually checks are declared. Gate denies any
 * ability a policy does not define, so the rest need no method to stay shut.
 *
 * Admin access to other people's orders is gated by the `access-admin` route
 * middleware, not by this policy.
 */
class OrderPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        return $order->user_id === $user->id;
    }
}
