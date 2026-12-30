<?php

namespace App\Http\Controllers\Api\V1\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class DashboardController extends Controller
{
    public function donors()
    {
        $local = DB::connection('tenant')->table('donors')->whereNull('deleted_at')->orderByDesc('id')->limit(30)->get();
        $central = DB::connection('central')->table('donors')
            ->whereIn('uuid', $local->pluck('central_donor_uuid'))->get()->keyBy('uuid');
        $last = DB::connection('tenant')->table('donations')
            ->selectRaw('donor_id, MAX(donation_date) d')->groupBy('donor_id')->pluck('d', 'donor_id');

        return response()->json(['data' => $local->map(fn ($x) => [
            'name' => $central[$x->central_donor_uuid]->full_name ?? $x->local_donor_number,
            'blood_group' => $central[$x->central_donor_uuid]->blood_group_verified ?? null,
            'last_donation_date' => $last[$x->id] ?? null,
            'status' => $x->status,
        ])]);
    }

    public function updateStatus(Request $request, string $uuid)
    {
        $new = $request->validate(['status' => 'required|in:approved,rejected,cancelled,fulfilled'])['status'];
        $allowed = ['pending' => ['approved', 'rejected', 'cancelled'], 'approved' => ['fulfilled', 'cancelled']];

        return DB::connection('tenant')->transaction(function () use ($uuid, $new, $allowed) {
            $q = DB::connection('tenant')->table('blood_requests')->where('uuid', $uuid);
            $row = (clone $q)->lockForUpdate()->first();
            abort_unless($row, 404, 'Request not found.');
            abort_unless(in_array($new, $allowed[$row->status] ?? [], true), 422, "Cannot change {$row->status} to {$new}.");
            $q->update(['status' => $new, 'updated_at' => now()]);

            return response()->json(['data' => ['uuid' => $uuid, 'status' => $new]]);
        });
    }

    public function alerts()
    {
        $db = DB::connection('tenant');
        $counts = $db->table('blood_units')->where('status', 'released')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->selectRaw('blood_group_id, COUNT(*) c')->groupBy('blood_group_id')->pluck('c', 'blood_group_id');
        $low = $db->table('blood_groups')->get()
            ->map(fn ($g) => ['label' => $g->label, 'units' => (int) ($counts[$g->id] ?? 0)])
            ->filter(fn ($g) => $g['units'] < 5)->values();
        $urgent = $db->table('blood_requests')->where('status', 'pending')
            ->whereIn('priority', ['urgent', 'emergency'])->count();

        return response()->json(['data' => ['low_stock' => $low, 'urgent_requests' => $urgent]]);
    }
}
