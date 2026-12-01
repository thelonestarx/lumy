<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\JadwalPakan;
use App\Models\ManajemenPakan;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil device aktif (misal SIMONAT-001)
        $device = Device::where('device_code', 'SIMONAT-001')->first() 
            ?? Device::first();

        $deviceId = $device ? $device->id : 1;

        // 2. Ambil data konfigurasi ikan
        $config = ManajemenPakan::where('device_id', $deviceId)->first();

        // 3. Ambil jadwal pakan dari DB
        $jadwalSesi = JadwalPakan::where('device_id', $deviceId)
            ->orderBy('waktu', 'asc')
            ->get();

        // 4. Hitung target dosis porsi (gram)
        $jumlahIkan = $config->jumlah_ikan ?? 0;
        $beratIkan = $config->berat_rata_rata ?? 0;
        $fase = $config->fase_pertumbuhan ?? 'pembesaran';

        $feedingRate = ($fase === 'benih') ? 0.05 : (($fase === 'pembesaran') ? 0.03 : 0.02);
        $targetHarianGram = round(($jumlahIkan * ($beratIkan / 1000)) * $feedingRate * 1000);
        
        $jumlahSesi = $jadwalSesi->count() > 0 ? $jadwalSesi->count() : 1;
        $targetPorsiGram = $targetHarianGram > 0 ? round($targetHarianGram / $jumlahSesi) : 0;

        return view('pengguna.dashboard', compact('jadwalSesi', 'targetPorsiGram', 'device'));
    }
}