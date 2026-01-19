<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PredictionController extends Controller
{
    public function getPrediction(Request $request)
    {
        // 1. Validasi input dari form (10 fitur)
        $request->validate([
            'input_1'  => 'required|numeric',
            'input_2'  => 'required|numeric',
            'input_3'  => 'required|numeric',
            'input_4'  => 'required|numeric',
            'input_5'  => 'required|numeric',
            'input_6'  => 'required|numeric',
            'input_7'  => 'required|numeric',
            'input_8'  => 'required|numeric',
            'input_9'  => 'required|numeric',
            'input_10' => 'required|numeric',
        ]);

        // 2. Ambil & mapping data input
        $inputData = [
            'fitur_1'  => (float) $request->input('input_1'),
            'fitur_2'  => (float) $request->input('input_2'),
            'fitur_3'  => (float) $request->input('input_3'),
            'fitur_4'  => (float) $request->input('input_4'),
            'fitur_5'  => (float) $request->input('input_5'),
            'fitur_6'  => (float) $request->input('input_6'),
            'fitur_7'  => (float) $request->input('input_7'),
            'fitur_8'  => (float) $request->input('input_8'),
            'fitur_9'  => (float) $request->input('input_9'),
            'fitur_10' => (float) $request->input('input_10'),
        ];

        // 3. Tembak ke API Python (Pastikan portnya 8000)
        try {
            $response = Http::post('http://127.0.0.1:8000/predict', $inputData);

            if ($response->successful()) {
                $result = $response->json();

                // 4. Ambil hasil prediksi
                $prediksi = $result['prediction']; // 0 atau 1

                return redirect()
                    ->route('dashboard')
                    ->with('prediksi', $prediksi);

            } else {
                return back()->with('error', 'Gagal terhubung ke API ML');
            }

        } catch (\Exception $e) {
            return back()->with(
                'error',
                'Server Python belum nyala: ' . $e->getMessage()
            );
        }
    }
}
