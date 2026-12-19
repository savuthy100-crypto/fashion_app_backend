<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    //get all addresses
    public function index(Request $request){
        $addresses = $request->user()
            ->addresses()
            ->latest()
            ->get();

        if(!$addresses){
            return response()->json([
                'success' => false,
                'data' => "No address please your address.",
            ]);
        }
        return response()->json([
            'success' => true,
            'data' => $addresses,
        ]);
    }

    //get one address
    public function show(Request $request, $id)
    {
        $address = $request->user()
            ->addresses()
            ->find($id);

        if(!$address){
            return response()->json([
                'success' => false,
                'data' => "No address please add now",
            ]);
        }
        return response()->json([
            'success' => true,
            'data' => $address,
        ]);
    }

    //add addresses
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'is_default' => ['sometimes', 'boolean'],
        ]);

        $address = DB::transaction(function () use ($request,$validated) {
            $user = $request->user();
            $makeDefault = ($validated['is_default'] ?? false)
                || !$user->addresses()->exists();
            if ($makeDefault) {
                $user->addresses()->update([
                    'is_default' => false,
                ]);
            }

            $validated['is_default'] = $makeDefault;

            return $user->addresses()->create($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Address created successfully',
            'data' => $address,
        ], 201);
    }

    //update address
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'is_default' => ['sometimes', 'boolean'],
        ]);

        $user = $request->user();

        $address = $user->addresses()->findOrFail($id);

        DB::transaction(function () use (
            $user,
            $address,
            $validated
        ) {
            if ($validated['is_default'] ?? false) {
                $user->addresses()->update([
                    'is_default' => false,
                ]);
            }

            $address->update($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully',
            'data' => $address->fresh(),
        ]);
    }

    //delete address
    public function destroy(Request $request, $id)
    {
        $address = $request->user()
            ->addresses()
            ->findOrFail($id);

        $wasDefault = $address->is_default;

        DB::transaction(function () use (
            $request,
            $address,
            $wasDefault
        ) {
            $address->delete();

            if ($wasDefault) {
                $nextAddress = $request->user()
                    ->addresses()
                    ->oldest()
                    ->first();

                if ($nextAddress) {
                    $nextAddress->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully',
        ]);
    }

    //set to default
    public function setDefault(Request $request, $id)
    {
        $user = $request->user();

        $address = $user->addresses()
            ->findOrFail($id);

        DB::transaction(function () use ($user, $address) {

            $user->addresses()->update([
                'is_default' => false,
            ]);

            $address->update([
                'is_default' => true,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Default address updated successfully',
            'data' => $address->fresh(),
        ]);
    }
}
