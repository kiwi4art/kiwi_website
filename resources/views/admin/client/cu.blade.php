@extends('admin.layouts.layout')

@section('head')
    {{-- <link href="{{ asset('assets/admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css"> --}}
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <style>
        .form-container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background-color: #f8f9fc;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #4e73df;
        }

        .form-container .btn-primary {
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <div class="form-container">
        <h2>{{ isset($content) ? 'Edit client' : 'Add New client' }}</h2>

        <form action="{{ isset($content) ? route('contents.update', $content->id) : route('contents.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if (isset($content))
                @method('PUT')
            @endif
            <div class="form-group">
                <label for="image">Logo</label>
                <input type="file" name="image_path" id="image" class="form-control">
                @if (isset($content) && $content->image_path)
                    <small class="text-muted">Current Image: {{ $content->image_path }}</small>
                @endif
            </div>
            <div class="form-group">
                <label for="index">Index</label>
                <input type="number" name="index" id="index" class="form-control" value="{{ $content->index ?? '' }}"
                    required>
            </div>

            <input type="hidden" name="type" value="{{ \App\Enums\TypeEnum::CLIENT->value }}">
            <button type="submit" class="btn btn-primary">
                {{ isset($content) ? 'Update client' : 'Create client' }}
            </button>
        </form>
    </div>
@endsection
