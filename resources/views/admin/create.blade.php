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

        .form-input-field:focus {
            border-color: #3b82f6;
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
            text-align: center;
            min-width: 120px;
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
            min-width: 120px;
        }
    </style>

    <div class="form-container-gray">
        <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-input-group">
                <input type="text" name="name" placeholder="Name" required class="form-input-field">
            </div>

            <div class="form-input-group">
                <input type="number" name="price" placeholder="Harga" required class="form-input-field">
            </div>

            <div class="form-input-group">
                <textarea name="description" placeholder="Deskripsi" rows="3" required class="form-input-field"></textarea>
            </div>

            <div class="form-input-group">
                <input type="file" name="image" required class="form-input-field" style="background: white;">
            </div>

            <div class="form-buttons-center">
                <a href="{{ route('admin.index') }}" class="btn-form-batal">Hapus</a>
                <button type="submit" class="btn-form-simpan">Simpan</button>
            </div>
        </form>
    </div>
@endsection
