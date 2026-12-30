<?php

namespace App\Http\Controllers\Api\V1\Tenant;

use App\Http\Controllers\Controller;
use App\Modules\Donations\Services\DonationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DonationController extends Controller
{
    public function store(Request $request, DonationService $service): JsonResponse
    {
        $data = $request->validate([
            'local_donor_uuid' => ['required', 'uuid'],
            'donation_type'    => ['required', 'in:whole_blood,platelets,plasma,double_red_cells'],
            'donation_date'    => ['required', 'date_format:Y-m-d H:i:s', 'before_or_equal:now'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ]);

        $donation = $service->register($data, (int) $request->user()->getAuthIdentifier());

        return response()->json(['data' => [
            'uuid'            => $donation->uuid,
            'donation_number' => $donation->donation_number,
            'donation_type'   => $donation->donation_type,
            'donation_date'   => $donation->donation_date,
            'status'          => $donation->status,
        ]], 201);
    }
}
