<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\PickupRequest;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PickupRequestController extends Controller
{
    public function index()
    {
        $pickupRequests = PickupRequest::with('user')->latest()->get();
        return view('admin.pickup-requests.index', compact('pickupRequests'));
    }

    public function show(PickupRequest $pickupRequest)
    {
        $wasteTypes = WasteType::all();
        return view('admin.pickup-requests.show', compact('pickupRequest', 'wasteTypes'));
    }

    public function update(Request $request, PickupRequest $pickupRequest)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,completed,rejected',
            'waste_types' => 'array',
            'waste_types.*.waste_type_id' => 'sometimes|required|exists:waste_types,id',
            'waste_types.*.weight' => 'sometimes|required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Perbarui status pengajuan
            $pickupRequest->update(['status' => $request->status]);

            // Jika status diubah menjadi 'completed', catat donasi
            if ($request->status === 'completed' && $request->has('waste_types')) {
                $totalPrice = 0;
                $donationItemsData = [];

                foreach ($request->waste_types as $item) {
                    $wasteType = WasteType::find($item['waste_type_id']);
                    if ($wasteType) {
                        $price = $wasteType->price_per_unit * $item['weight'];
                        $totalPrice += $price;

                        $donationItemsData[] = [
                            'waste_type_id' => $wasteType->id,
                            'weight' => $item['weight'],
                            'subtotal_price' => $price,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                // Buat donasi utama
                $donation = $pickupRequest->donation()->create([
                    'user_id' => $pickupRequest->user_id,
                    'total_price' => $totalPrice,
                ]);

                // Tambahkan detail sampah ke donasi
                $donation->donationItems()->createMany($donationItemsData);
            }

            DB::commit();

            return redirect()
                ->route('admin.pickup-requests.index')
                ->with('success', 'Status pengajuan berhasil diperbarui dan donasi dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat memproses pengajuan. Silakan coba lagi.');
        }
    }
}
