@extends('layouts.admin')

@section('content')
    <style>
        .form-container-gray {
            max-width: 750px;
            margin: 0 auto;
            background-color: #f3f4f6;
            border-radius: 8px;
            padding: 35px;
        }

        .form-input-group {
            margin-bottom: 15px;
        }

        .form-input-field {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 12px 15px;
            font-size: 14px;
            outline: none;
        }

        .form-buttons-center {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
        }

        .btn-form-batal {
            background-color: #ef4444;
            color: white;
            text-decoration: none;
            padding: 10px 30px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-form-simpan {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
        }
    </style>

    <div class="form-container-gray">
        <h2 style="margin-bottom: 20px;">Edit Mobil: {{ $car->name }}</h2>

        <form action="{{ route('admin.update', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-input-group">
                <input type="text" name="name" value="{{ $car->name }}" required class="form-input-field">
            </div>

            <div class="form-input-group">
                <input type="number" name="price" value="{{ $car->price }}" required class="form-input-field">
            </div>

            <div class="form-input-group">
                <textarea name="description" rows="3" required class="form-input-field">{{ $car->description }}</textarea>
            </div>

            <div class="form-input-group">
                <p style="font-size: 12px; color: #666;">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                <input type="file" name="image" class="form-input-field" style="background: white;">
            </div>

            <div class="form-buttons-center">
                <a href="{{ route('admin.index') }}" class="btn-form-batal">Batal</a>
                <button type="submit" class="btn-form-simpan">Update</button>
            </div>
        </form>
    </div>
@endsection
