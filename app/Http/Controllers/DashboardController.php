<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use App\Models\Sentimen;


class DashboardController extends Controller
{
    public function index()
    {
        
        // 3. Ambil data terakhir dari database
        $sentiment = Sentimen::latest()->first();

        // 4. Siapkan data (Handle jika DB kosong agar tidak error)
        // Format: [Positif, Netral, Negatif] -> Urutan terserah Anda
        $dataChart = [
            intval($sentiment->positif ?? 0),
            intval($sentiment->netral ?? 0),
            intval($sentiment->negatif ?? 0)
        ];


        $sentiment = [
            'labels' => ['Positif','Netral','Negatif'],
            'values' => $dataChart,
            'colors' => ['#31C7A7', '#F6B23B', '#F56B6B'],
        ];
        // di method index()
        // $sentiment = [
        // 'labels' => ['Positif','Netral','Negatif'],
        // 'values' => [5500, 2500, 1500],
        // 'colors' => ['#31C7A7', '#F6B23B', '#F56B6B'],
        // ];

        return view('pages.dashboard', compact('sentiment'));
    }

}
