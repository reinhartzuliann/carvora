@extends('layouts.admin')

@section('content')
    <style>
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .admin-header h1 {
            font-size: 24px;
            font-weight: bold;
            color: #212529;
        }

        .btn-tambah {
            background-color: #3b82f6;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .admin-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .admin-card-actions {
            background-color: #f8f9fa;
            padding: 10px;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 10px;
        }

        .btn-action-edit {
            flex-grow: 1;
            text-align: center;
            background: #e9ecef;
            color: #495057;
            text-decoration: none;
            padding: 6px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-action-hapus {
            flex-grow: 1;
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>

    <div class="admin-header">
        <h1>Daftar Mobil</h1>
        <a href="{{ route('admin.create') }}" class="btn-tambah">Tambah +</a>
    </div>

    <div class="admin-grid">
        @forelse($cars as $car)
            <div class="admin-card">
                <div style="height: 130px; background: #f1f3f5;"><img src="{{ asset('storage/' . $car->image) }}"
                        style="width: 100%; height: 100%; object-fit: cover;"></div>
                <div style="padding: 12px;">
                    <h4 style="font-weight: bold; font-size: 15px; margin-bottom: 2px;">{{ $car->name }}</h4>
                    <p style="color: #6c757d; font-size: 13px;">Rp {{ number_format($car->price, 0, ',', '.') }}</p>
                </div>
                <div class="admin-card-actions">
                    <a href="{{ route('admin.edit', $car->id) }}" class="btn-action-edit">Edit</a>
                    <form action="{{ route('admin.delete', $car->id) }}" method="POST" style="flex-grow: 1;"
                        onsubmit="return confirm('Hapus mobil ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action-hapus">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p style="color: #adb5bd; grid-column: 1/-1; text-align: center; padding: 40px 0;">Postingan kosong. Klik
                Tambah.</p>
        @endforelse
    </div>
@endsection
