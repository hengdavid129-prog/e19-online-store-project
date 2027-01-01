<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolicyAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_non_owner_is_refused_an_address_update_before_validation_runs(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $address = Address::factory()->for($owner)->create(['name' => 'Sok Dara']);

        // An empty payload breaks every rule in AddressRequest. Authorization
        // has to answer first, or the reply describes the rules to someone who
        // should only ever be told no.
        $response = $this->actingAs($intruder)
            ->put(route('addresses.update', $address), []);

        $response->assertForbidden();
        $response->assertSessionHasNoErrors();
        $this->assertSame('Sok Dara', $address->fresh()->name);
    }

    public function test_the_owner_still_gets_validation_errors_on_an_address_update(): void
    {
        $owner = User::factory()->create();
        $address = Address::factory()->for($owner)->create();

        $response = $this->actingAs($owner)
            ->from(route('addresses.index'))
            ->put(route('addresses.update', $address), []);

        $response->assertRedirect(route('addresses.index'));
        $response->assertSessionHasErrors([
            'name', 'phone', 'house_no', 'commune', 'district', 'province', 'country',
        ]);
    }

    public function test_the_owner_can_update_their_address(): void
    {
        $owner = User::factory()->create();
        $address = Address::factory()->for($owner)->create(['name' => 'Sok Dara']);

        $response = $this->actingAs($owner)
            ->put(route('addresses.update', $address), $this->addressPayload(['name' => 'Chan Thida']));

        $response->assertSessionHasNoErrors();
        $this->assertSame('Chan Thida', $address->fresh()->name);
    }

    public function test_a_non_owner_cannot_delete_an_address(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $address = Address::factory()->for($owner)->create();

        $this->actingAs($intruder)
            ->delete(route('addresses.destroy', $address))
            ->assertForbidden();

        $this->assertModelExists($address);
    }

    public function test_a_non_owner_is_refused_a_cart_item_update_before_validation_runs(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $item = CartItem::factory()->for(Cart::factory()->for($owner))->create(['quantity' => 3]);

        // quantity 0 fails the min:1 rule, so validation would speak first if
        // the request still authorized after validating.
        $response = $this->actingAs($intruder)
            ->patch(route('cart.update', $item), ['quantity' => 0]);

        $response->assertForbidden();
        $response->assertSessionHasNoErrors();
        $this->assertSame(3, $item->fresh()->quantity);
    }

    public function test_the_owner_still_gets_validation_errors_on_a_cart_item_update(): void
    {
        $owner = User::factory()->create();
        $item = CartItem::factory()->for(Cart::factory()->for($owner))->create();

        $response = $this->actingAs($owner)
            ->from(route('cart.index'))
            ->patch(route('cart.update', $item), ['quantity' => 0]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHasErrors('quantity');
    }

    public function test_the_owner_can_update_their_cart_item(): void
    {
        $owner = User::factory()->create();
        $item = CartItem::factory()
            ->for(Cart::factory()->for($owner))
            ->for(Product::factory()->state(['stock' => 10]))
            ->create(['quantity' => 1]);

        $response = $this->actingAs($owner)
            ->patch(route('cart.update', $item), ['quantity' => 4]);

        $response->assertSessionHasNoErrors();
        $this->assertSame(4, $item->fresh()->quantity);
    }

    public function test_a_signed_in_user_cannot_update_a_guest_cart_item(): void
    {
        $user = User::factory()->create();
        $item = CartItem::factory()->for(Cart::factory()->guest())->create();

        // A guest cart has a null user_id. The policy compares strictly so it
        // cannot be matched by a signed-in user.
        $this->actingAs($user)
            ->patch(route('cart.update', $item), ['quantity' => 2])
            ->assertForbidden();
    }

    public function test_a_non_owner_cannot_delete_a_cart_item(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $item = CartItem::factory()->for(Cart::factory()->for($owner))->create();

        $this->actingAs($intruder)
            ->delete(route('cart.destroy', $item))
            ->assertForbidden();

        $this->assertModelExists($item);
    }

    /**
     * A payload that satisfies every rule in AddressRequest.
     *
     * @return array<string, mixed>
     */
    private function addressPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Sok Dara',
            'phone' => '0123456789',
            'house_no' => '12B',
            'commune' => 'Boeung Keng Kang',
            'district' => 'Chamkar Mon',
            'province' => 'Phnom Penh',
            'country' => 'Cambodia',
        ], $overrides);
    }
}
