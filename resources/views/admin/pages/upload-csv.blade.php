@extends('admin.layouts.adm-app')

@section('content')
    <div style="max-width:600px;margin:24px auto;padding:16px;border:1px solid #ddd;border-radius:6px;">
        <h2>Upload CSV File</h2>

        @if(session('status'))
            <div style="padding:8px;background:#e6ffed;border:1px solid #b7f0c6;margin-bottom:12px;">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div style="color:#b00020;margin-bottom:12px;">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.upload.csv') }}" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom:12px;">
                <label for="csv_file">Pilih file CSV</label><br>
                <input type="file" id="csv_file" name="csv_file" accept=".csv,text/csv" required>
            </div>

            <button type="submit">Upload</button>
        </form>
    </div>
@endsection
