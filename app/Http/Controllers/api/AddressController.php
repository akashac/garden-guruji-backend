<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $addresses = Address::where('user_id', $userId)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        return response()->json(['addresses' => $addresses]);
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;

        $data = $this->validated($request);
        $data['user_id'] = $userId;

        return DB::transaction(function () use ($data, $userId) {
            // if first address, force default
            $isFirst = Address::where('user_id', $userId)->count() === 0;
            if ($isFirst) {
                $data['is_default'] = true;
            }

            // if this should be default, unset others
            if (!empty($data['is_default'])) {
                Address::where('user_id', $userId)->update(['is_default' => false]);
                $data['is_default'] = true;
            }

            $addr = Address::create($data);

            $addresses = Address::where('user_id', $userId)
                ->orderByDesc('is_default')
                ->orderByDesc('id')
                ->get();

            return response()->json([
                'message'   => 'Address created',
                'address'   => $addr,
                'addresses' => $addresses
            ], 201);
        });
    }

    public function update(Request $request, Address $addr)
    {
        $userId = $request->user()->id;
        if ($addr->user_id !== $userId) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $this->validated($request, partial: true);

        return DB::transaction(function () use ($data, $addr, $userId) {
            // handle default switching
            if (array_key_exists('is_default', $data) && $data['is_default']) {
                Address::where('user_id', $userId)->update(['is_default' => false]);
                $data['is_default'] = true;
            }

            $addr->update($data);

            // ensure at least one default remains
            $hasDefault = Address::where('user_id', $userId)->where('is_default', true)->exists();
            if (!$hasDefault) {
                Address::where('user_id', $userId)->where('id', $addr->id)->update(['is_default' => true]);
            }

            $addresses = Address::where('user_id', $userId)
                ->orderByDesc('is_default')
                ->orderByDesc('id')
                ->get();

            return response()->json([
                'message'   => 'Address updated',
                'address'   => $addr->fresh(),
                'addresses' => $addresses
            ]);
        });
    }

    public function destroy(Request $request, Address $addr)
    {
        $userId = $request->user()->id;
        if ($addr->user_id !== $userId) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return DB::transaction(function () use ($addr, $userId) {
            $wasDefault = (bool) $addr->is_default;
            $addr->delete();

            if ($wasDefault) {
                $fallback = Address::where('user_id', $userId)->orderByDesc('id')->first();
                if ($fallback) {
                    $fallback->update(['is_default' => true]);
                }
            }

            $addresses = Address::where('user_id', $userId)
                ->orderByDesc('is_default')
                ->orderByDesc('id')
                ->get();

            return response()->json([
                'message'   => 'Address deleted',
                'addresses' => $addresses
            ]);
        });
    }

    public function setDefault(Request $request, Address $addr)
    {
        $userId = $request->user()->id;
        if ($addr->user_id !== $userId) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return DB::transaction(function () use ($userId, $addr) {
            Address::where('user_id', $userId)->update(['is_default' => false]);
            $addr->update(['is_default' => true]);

            $addresses = Address::where('user_id', $userId)
                ->orderByDesc('is_default')
                ->orderByDesc('id')
                ->get();

            return response()->json([
                'message'   => 'Default address set',
                'addresses' => $addresses
            ]);
        });
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $rules = [
            'name'           => [$partial ? 'sometimes' : 'required', 'string', 'max:120'],
            'phone'          => [$partial ? 'sometimes' : 'required', 'string', 'max:40'],
            'email'          => [$partial ? 'sometimes' : 'required', 'email', 'max:150'],
            'address_line1'  => [$partial ? 'sometimes' : 'required', 'string', 'max:255'],
            'address_line2'  => ['sometimes', 'nullable', 'string', 'max:255'],
            'city'           => [$partial ? 'sometimes' : 'required', 'string', 'max:120'],
            'state'          => [$partial ? 'sometimes' : 'required', 'string', 'max:120'],
            'postal_code'    => [$partial ? 'sometimes' : 'required', 'string', 'max:20'],
            'country'        => [$partial ? 'sometimes' : 'required', 'string', 'max:120'],
            'is_default'     => ['sometimes', 'boolean'],
        ];
        return $request->validate($rules);
    }
}
