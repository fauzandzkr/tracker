@extends('layouts.app')

@section('content')
    

<div>
    <h1 class="text-2xl font-semibold text-[#1F2937] mb-1">Dashboard</h1>
    <p class="text-sm text-[#7F8895]">Ringkasan data dan analisis terkini</p>

    <hr class="border border-[#afafaf] my-6">
    
    <!-- TEST FORM / GET API -->
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <form 
            action="{{ url('/predict') }}" 
            method="POST"
            class="bg-white p-8 rounded-xl shadow-lg w-full max-w-xl">
            @csrf

            <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
                Form Prediksi
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 1
                    </label>
                    <input type="number" name="input_1" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 2
                    </label>
                    <input type="number" name="input_2" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 3
                    </label>
                    <input type="number" name="input_3" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 4
                    </label>
                    <input type="number" name="input_4" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 5
                    </label>
                    <input type="number" name="input_5" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 6
                    </label>
                    <input type="number" name="input_6" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 7
                    </label>
                    <input type="number" name="input_7" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 8
                    </label>
                    <input type="number" name="input_8" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 9
                    </label>
                    <input type="number" name="input_9" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fitur 10
                    </label>
                    <input type="number" name="input_10" step="any" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

            </div>

            <div class="mt-6">
                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg
                          font-semibold hover:bg-blue-700 transition">
                    Prediksi
                </button>
            </div>

        </form>

        @if (session('prediksi') !== null)
            <div class="mt-6 p-4 rounded-lg 
                {{ session('prediksi') == 1 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                
                <h3 class="text-lg font-semibold">
                    Hasil Prediksi
                </h3>

                @if (session('prediksi') == 1)
                    <p>⚠️ Perusahaan Berpotensi Bangkrut</p>
                @else
                    <p>✅ Perusahaan Tidak Bangkrut</p>
                @endif
            </div>
        @endif

    </div>
    <!-- END TEST FORM / GET API -->

</div>

<div class="flex w-full justify-between gap-5 items-stretch">

    <!-- Analisis Sentimen -->
    <div class="bg-white w-full rounded-2xl py-4 px-6 flex flex-col" style="min-height:320px">
        <span class="flex items-center gap-2 text-lg font-semibold mb-4">
            <h1 class="text-[#1F2937]">Analisis Sentimen</h1>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7F8895" class="bi bi-info-circle" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
            </svg>
        </span>

        <div class="w-full flex-1 flex items-center justify-center">
          <div class="w-full">
            <canvas id="sentimentChart" class="w-[55%]"></canvas>
          </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
        
        <hr class="border border-[#f4f4f4]">

        <a href="" class="mt-4 flex items-center justify-end gap-2 text-sm font-medium text-[#7F8895] hover:text-[#1F2937]">
            <h1>Selengkapnya</h1>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
            </svg>
        </a>

    </div>

    <!-- Deteksi Kebangkrutan -->
    <div class="bg-white w-full rounded-2xl p-4 flex flex-col" style="min-height:320px">
        <span class="flex items-center gap-2 text-lg font-semibold mb-4">
            <h1 class="text-[#1F2937]">Deteksi Kebangkrutan</h1>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7F8895" class="bi bi-info-circle" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
            </svg>
        </span>
        <div class="flex-1 flex items-center justify-center">
            <!-- Konten deteksi kebangkrutan isi di sini, ukurannya akan sama dengan Analisis Sentimen -->
            <p class="text-gray-500">Ringkasan hasil deteksi akan tampil di sini.</p>
        </div>

        <hr class="border border-[#f4f4f4]">
        <a href="" class="mt-4 flex items-center justify-end gap-2 text-sm font-medium text-[#7F8895] hover:text-[#1F2937]">
            <h1>Selengkapnya</h1>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
            </svg>
        </a>

    </div>
    
</div>


<script>
  // Data dari Controller (Pastikan controller mengirim label murni: 'Positif', 'Netral', dll)
  const sentiment = @json($sentiment);

  // Hitung total & persentase di awal
  const total = sentiment.values.reduce((a, b) => a + b, 0);
  const percents = sentiment.values.map(v => Math.round((v / total) * 100));

  // ==== KONFIGURASI ====
  const CONNECTOR_OFFSET = 18;    
  const CONNECTOR_HLEN = 24;      
  const CONNECTOR_LINE_COLOR = '#1F2937';
  const CONNECTOR_LINE_WIDTH = 1;
  const CONNECTOR_TEXT_COLOR = '#374151';
  const CONNECTOR_FONT_SIZE = 12;
  const CONNECTOR_PADDING = 18;    
  // ======================

  const sliceConnector = {
    id: 'sliceConnector',
    afterDraw(chart) {
      const {ctx} = chart;
      const canvasWidth = chart.width;

      chart.data.datasets.forEach((dataset, dsIndex) => {
        const meta = chart.getDatasetMeta(dsIndex);
        meta.data.forEach((arc, i) => {
          
          // --- LOGIKA POSISI GARIS (TIDAK BERUBAH) ---
          const startAngle = arc.startAngle;
          const endAngle = arc.endAngle;
          const angle = (startAngle + endAngle) / 2;
          const cx = arc.x;
          const cy = arc.y;
          const outer = arc.outerRadius;

          const sx = cx + Math.cos(angle) * outer;
          const sy = cy + Math.sin(angle) * outer;
          const ex = cx + Math.cos(angle) * (outer + CONNECTOR_OFFSET);
          const ey = cy + Math.sin(angle) * (outer + CONNECTOR_OFFSET);

          const side = Math.cos(angle) >= 0 ? 1 : -1;
          let hx = ex + side * CONNECTOR_HLEN;
          const hy = ey;

          // --- BAGIAN INI YANG DIUBAH ---
          // Format Lama: Label - Value (Percent%)
          // Format Baru: Percent% Label (Contoh: 15% Positif)
          
          const labelText = `${percents[i]}% ${chart.data.labels[i]}`;
          
          // ------------------------------

          ctx.font = `600 ${CONNECTOR_FONT_SIZE}px Inter, Arial, sans-serif`;
          const textWidth = ctx.measureText(labelText).width;

          // Clamp text agar tidak keluar canvas
          if (side > 0) {
            const txDesired = hx + 6;
            const maxStart = canvasWidth - CONNECTOR_PADDING - textWidth;
            const tx = Math.min(txDesired, Math.max(CONNECTOR_PADDING, maxStart));
            hx = tx - 6;
          } else {
            const txDesired = hx - 6;
            const minEnd = CONNECTOR_PADDING + textWidth;
            const tx = Math.max(txDesired, Math.min(canvasWidth - CONNECTOR_PADDING - textWidth, minEnd));
            hx = tx + 6;
          }

          // Gambar Garis
          ctx.save();
          ctx.strokeStyle = CONNECTOR_LINE_COLOR;
          ctx.lineWidth = CONNECTOR_LINE_WIDTH;
          ctx.beginPath();
          ctx.moveTo(sx, sy);
          ctx.lineTo(ex, ey);
          ctx.lineTo(hx, hy);
          ctx.stroke();

          // Gambar Teks
          ctx.fillStyle = CONNECTOR_TEXT_COLOR;
          ctx.textBaseline = 'middle';
          if (side > 0) {
            ctx.textAlign = 'left';
            ctx.fillText(labelText, hx + 6, hy);
          } else {
            ctx.textAlign = 'right';
            ctx.fillText(labelText, hx - 6, hy);
          }
          ctx.restore();
        });
      });
    }
  };

  Chart.register(sliceConnector);

  const ctx = document.getElementById('sentimentChart').getContext('2d');

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: sentiment.labels, // Label murni: ['Positif', 'Netral', ...]
      datasets: [{
        data: sentiment.values,
        backgroundColor: sentiment.colors,
        borderWidth: 0,
        borderRadius: 6,
        spacing: 4,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '65%',
      plugins: {
      legend: { 
            display: true, 
            position: 'bottom',
            labels: {
                usePointStyle: true,
                padding: 40,
                font: {
                    family: "'Inter', sans-serif",
                    size: 14,

                },
                // Fungsi ini menimpa teks legend bawaan
                generateLabels: function(chart) {
                    const data = chart.data;
                    if (data.labels.length && data.datasets.length) {
                        return data.labels.map(function(label, i) {
                            // Ambil nilai asli (jumlah data) dari dataset
                            const value = data.datasets[0].data[i];
                            const color = data.datasets[0].backgroundColor[i];

                            return {
                                // Teks yang akan muncul di Legend
                                text: value + ' Data', // Contoh Hasil: "17 Data"
                                
                                // Styling agar titik (point) sesuai warna slice
                                fillStyle: color,
                                strokeStyle: color,
                                fontColor: '#7F8895',
                                lineWidth: 0,
                                hidden: isNaN(value) || chart.getDatasetMeta(0).data[i].hidden,
                                index: i
                            };
                        });
                    }
                    return [];
                }
            }
         },
        tooltip: { enabled: false } // Matikan tooltip agar tidak menutupi label garis
      },
      layout: {
            padding: {
                top: 20,
                bottom: 20,
                left: 0,
                right: 0
            }
        },
    }
  });
</script>


@endsection
