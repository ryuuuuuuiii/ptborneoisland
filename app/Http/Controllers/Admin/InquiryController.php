<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Inquiry;
use App\Models\InquiryTrackingLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $type = $request->query('type', 'all');

        $query = Inquiry::query()->with(['product', 'variant'])->withCount('trackingLogs')->latest();

        if ($status !== 'all') {
            match ($status) {
                'diterima', 'baru' => $query->where('status', 'baru'),
                'penawaran_terkirim' => $query->where('status', 'penawaran_terkirim'),
                'dikemas' => $query->where('tracking_stage', 'dikemas')->whereNotIn('status', ['selesai', 'dibatalkan']),
                'dikirim' => $query->whereIn('tracking_stage', ['dikirim', 'transit'])->whereNotIn('status', ['selesai', 'dibatalkan']),
                'diproses' => $query->where('status', 'diproses'),
                'tiba', 'selesai' => $query->where(fn ($q) => $q->where('status', 'selesai')->orWhere('tracking_stage', 'tiba')),
                'dibatalkan' => $query->where(fn ($q) => $q->where('status', 'dibatalkan')->orWhere('tracking_stage', 'dibatalkan')),
                default => $query->where('status', $status),
            };
        }
        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $inquiries = $query->paginate(15)->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'status', 'type'));
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,penawaran_terkirim,selesai,dibatalkan,diterima,dikemas,dikirim,transit,tiba',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $input = $validated['status'];
        $previousStage = $inquiry->effective_tracking_stage;

        [$nextStatus, $nextStage] = match ($input) {
            'diterima', 'baru' => ['baru', 'diterima'],
            'penawaran_terkirim' => ['penawaran_terkirim', $inquiry->tracking_stage ?: 'diterima'],
            'dikemas' => ['diproses', 'dikemas'],
            'dikirim' => ['diproses', 'dikirim'],
            'transit' => ['diproses', 'transit'],
            'diproses' => ['diproses', $previousStage === 'diterima' ? 'dikemas' : $previousStage],
            'tiba', 'selesai' => ['selesai', 'tiba'],
            'dibatalkan' => ['dibatalkan', 'dibatalkan'],
            default => [$inquiry->status, $inquiry->tracking_stage ?: 'diterima'],
        };

        $inquiry->update([
            'status' => $nextStatus,
            'tracking_stage' => $nextStage,
            'admin_notes' => $validated['admin_notes'] ?? $inquiry->admin_notes,
        ]);

        // Keep buyer tracking timeline synchronized when status stage changes from the quick list
        if ($nextStage !== $previousStage) {
            $originLabel = (string) CompanySetting::getVal('origin_label', 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala');
            $originLat = (float) CompanySetting::getVal('origin_lat', -3.2618);
            $originLng = (float) CompanySetting::getVal('origin_lng', 114.5762);

            $destLat = $inquiry->destination_lat;
            $destLng = $inquiry->destination_lng;
            if (($destLat === null || $destLng === null) && filled($inquiry->destination_city)) {
                $coords = Inquiry::resolveCityCoordinates($inquiry->destination_city);
                if ($coords) {
                    [$destLat, $destLng] = $coords;
                }
            }

            $logMeta = match ($nextStage) {
                'diterima' => [
                    'title' => 'Pesanan Diterima',
                    'location_name' => $originLabel,
                    'description' => 'Pesanan telah diterima dan sedang menunggu penyiapan oleh tim gudang.',
                    'lat' => $originLat,
                    'lng' => $originLng,
                ],
                'dikemas' => [
                    'title' => 'Sedang Dikemas & QC Grade A',
                    'location_name' => $originLabel,
                    'description' => 'Pesanan sedang disiapkan, ditimbang, dan dikemas rapi sesuai standar mutu Grade A.',
                    'lat' => $originLat,
                    'lng' => $originLng,
                ],
                'dikirim' => [
                    'title' => 'Pesanan Dalam Pengiriman',
                    'location_name' => 'Berangkat dari Gudang Asal menuju ' . ($inquiry->destination_city ?: 'Alamat Tujuan'),
                    'description' => 'Pesanan telah diberangkatkan menuju lokasi tujuan pengiriman.',
                    'lat' => $originLat,
                    'lng' => $originLng,
                ],
                'transit' => [
                    'title' => 'Transit / Menuju Tujuan',
                    'location_name' => 'Jalur Transit menuju ' . ($inquiry->destination_city ?: 'Alamat Tujuan'),
                    'description' => 'Pesanan sedang dalam perjalanan mendekati kota tujuan.',
                    'lat' => null,
                    'lng' => null,
                ],
                'tiba' => [
                    'title' => 'Pesanan Tiba & Selesai',
                    'location_name' => $inquiry->destination_city ?: 'Alamat Penerima',
                    'description' => 'Pesanan telah tiba di tujuan dan dinyatakan selesai oleh tim PT Borneo Island.',
                    'lat' => $destLat,
                    'lng' => $destLng,
                ],
                'dibatalkan' => [
                    'title' => 'Pesanan Dibatalkan',
                    'location_name' => $originLabel,
                    'description' => $inquiry->admin_notes ?: 'Pesanan dibatalkan sesuai konfirmasi dengan tim sales.',
                    'lat' => null,
                    'lng' => null,
                ],
                default => null,
            };

            if ($logMeta) {
                $inquiry->trackingLogs()->create([
                    'stage' => $nextStage,
                    'title' => $logMeta['title'],
                    'location_name' => $logMeta['location_name'],
                    'description' => $logMeta['description'],
                    'lat' => $logMeta['lat'],
                    'lng' => $logMeta['lng'],
                    'logged_at' => now(),
                ]);
            }
        }

        return back()->with('success', "Status pesanan {$inquiry->inquiry_code} berhasil diperbarui ke \"{$inquiry->fresh()->unified_status_label}\" dan otomatis tersinkron ke halaman lacak pembeli.");
    }

    public function tracking(Inquiry $inquiry): View
    {
        $inquiry->load(['product', 'variant', 'trackingLogs']);

        $origin = [
            'label' => (string) CompanySetting::getVal('origin_label', 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala'),
            'lat' => (float) CompanySetting::getVal('origin_lat', -3.2618),
            'lng' => (float) CompanySetting::getVal('origin_lng', 114.5762),
        ];

        return view('admin.inquiries.tracking', compact('inquiry', 'origin'));
    }

    public function storeTracking(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'stage' => 'required|in:diterima,dikemas,dikirim,transit,tiba,dibatalkan',
            'title' => 'required|string|max:140',
            'location_name' => 'nullable|string|max:180',
            'description' => 'nullable|string|max:1000',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'courier_name' => 'nullable|string|max:100',
            'tracking_number' => 'nullable|string|max:100',
            'estimated_arrival' => 'nullable|string|max:100',
            'destination_city' => 'nullable|string|max:200',
            'destination_lat' => 'nullable|numeric|between:-90,90',
            'destination_lng' => 'nullable|numeric|between:-180,180',
        ]);

        $destLat = isset($validated['destination_lat']) && $validated['destination_lat'] !== '' ? (float) $validated['destination_lat'] : $inquiry->destination_lat;
        $destLng = isset($validated['destination_lng']) && $validated['destination_lng'] !== '' ? (float) $validated['destination_lng'] : $inquiry->destination_lng;

        $mappedStatus = match ($validated['stage']) {
            'diterima' => 'baru',
            'tiba' => 'selesai',
            'dibatalkan' => 'dibatalkan',
            'dikemas', 'dikirim', 'transit' => 'diproses',
            default => $inquiry->status,
        };

        $inquiry->update([
            'tracking_stage' => $validated['stage'],
            'status' => $mappedStatus,
            'courier_name' => $validated['courier_name'] ?? $inquiry->courier_name,
            'tracking_number' => $validated['tracking_number'] ?? $inquiry->tracking_number,
            'estimated_arrival' => $validated['estimated_arrival'] ?? $inquiry->estimated_arrival,
            'destination_city' => $validated['destination_city'] ?? $inquiry->destination_city,
            'destination_lat' => $destLat,
            'destination_lng' => $destLng,
        ]);

        $inquiry->trackingLogs()->create([
            'stage' => $validated['stage'],
            'title' => $validated['title'],
            'location_name' => $validated['location_name'] ?? null,
            'description' => $validated['description'] ?? null,
            'lat' => isset($validated['lat']) && $validated['lat'] !== '' ? (float) $validated['lat'] : null,
            'lng' => isset($validated['lng']) && $validated['lng'] !== '' ? (float) $validated['lng'] : null,
            'logged_at' => now(),
        ]);

        return back()->with('success', "Update tracking {$inquiry->inquiry_code} berhasil disimpan dan langsung terlihat di halaman lacak pembeli.");
    }

    public function destroyTrackingLog(Inquiry $inquiry, InquiryTrackingLog $log): RedirectResponse
    {
        abort_if($log->inquiry_id !== $inquiry->id, 404);
        $log->delete();

        $latest = $inquiry->trackingLogs()->get()->last();
        if ($latest) {
            $syncedStatus = match ($latest->stage) {
                'diterima' => 'baru',
                'tiba' => 'selesai',
                'dibatalkan' => 'dibatalkan',
                'dikemas', 'dikirim', 'transit' => 'diproses',
                default => $inquiry->status,
            };
            $inquiry->update([
                'tracking_stage' => $latest->stage,
                'status' => $syncedStatus,
            ]);
        }

        return back()->with('success', 'Titik riwayat tracking berhasil dihapus.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $code = $inquiry->inquiry_code;
        $inquiry->delete();

        return back()->with('success', "Data permintaan {$code} telah dihapus.");
    }
}
