<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Models\Address;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Gate;

class AddressController extends Controller
{
    public function index() {
        return view('account.address.index', [
            'addresses' => auth()->user()->addresses()->orderByDesc('is_default')->get(),
        ]);
    }
    
    public function store(AddressRequest $request) {
        $validated = $request->validated();
        $validated['is_default'] = $request->boolean('is_default');

        try {
            DB::transaction(function () use ($validated) {
                $address = auth()->user()->addresses()->create($validated);
                $this->syncDefault($address);
            });
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Failed to save the address.');
        }
        return back()->with('message', 'Address saved successfully.');
    }

    public function update(AddressRequest $request, Address $address) {
        Gate::authorize('update', $address);

        $validated = $request->validated();
        $validated['is_default'] = $request->boolean('is_default');

        try {
            DB::transaction(function () use ($validated, $address) {
                $address->update($validated);
                $this->syncDefault($address);
            });
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Failed to update the address.');
        }
        return back()->with('message', 'Address updated successfully.');
    }

    public function destroy(Address $address) {
        Gate::authorize('delete', $address);

        try {
            $address->delete();
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Failed to delete the address.');
        }

        return back()->with('message', 'Address deleted successfully.');
    }

    /**
     * Exactly one address per user carries the default flag.
     */
    private function syncDefault(Address $address): void {
        if (! $address->is_default) {
            return;
        }

        Address::where('user_id', $address->user_id)
            ->whereKeyNot($address->id)
            ->update(['is_default' => false]);
    }
}
