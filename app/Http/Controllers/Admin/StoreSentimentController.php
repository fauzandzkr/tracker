<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Sentimen;

class StoreSentimentController extends Controller
{

    public function form()
    {
        return view('admin.pages.upload-csv');
    }


    
    public function store(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');

        $response = Http::attach(
            'file',
            file_get_contents($file->getRealPath()),
            $file->getClientOriginalName()
        )->post('http://127.0.0.1:8001/process-sentiment'); 
        
        // )->post(config('services.fastapi.url') ?: env('FASTAPI_URL', 'http://127.0.0.1:8001') . '/process-sentiment'); 

        $data = $response->json();

        // dd($response->json());

        Sentimen::create([
            'namaFile' => $file->getClientOriginalName(),
            'positif' => $data['counts']['positif'] ?? 0,
            'negatif' => $data['counts']['negatif'] ?? 0,
            'netral' => $data['counts']['netral'] ?? 0,
        ]);

        return back()->with('success', 'Sentimen berhasil diproses & disimpan');
    }
}
