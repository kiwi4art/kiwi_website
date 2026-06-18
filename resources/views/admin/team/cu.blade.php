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
        <h2>{{ isset($content) ? 'Edit Person' : 'Add New Person' }}</h2>

        <form action="{{ isset($content) ? route('contents.update', $content->id) : route('contents.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if (isset($content))
                @method('PUT')
            @endif
            <div class="form-group">
                <label for="title">Name</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $content->title ?? '' }}"
                    required>
            </div>
            <div class="form-group">
                <label for="sub_title">Specialization</label>
                <input type="text" name="sub_title" id="sub_title" class="form-control"
                    value="{{ $content->sub_title ?? '' }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4" required>{{ $content->description ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label for="index">Index</label>
                <input type="number" name="index" id="index" class="form-control" value="{{ $content->index ?? '' }}"
                    required>
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image_path" id="image" class="form-control">
                @if (isset($content) && $content->image_path)
                    <small class="text-muted">Current Image: {{ $content->image_path }}</small>
                @endif
            </div>
            <input type="hidden" name="type" value="{{ \App\Enums\TypeEnum::TEAM->value }}">
            <button type="submit" class="btn btn-primary">
                {{ isset($content) ? 'Update Person' : 'Create Person' }}
            </button>
        </form>
    </div>
@endsection
