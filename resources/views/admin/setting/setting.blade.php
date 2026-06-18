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
        <h2>Settings</h2>

        <form action="{{ route('setting.update', $setting->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $setting->title ?? '' }}"
                    required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4" required>{{ $setting->description ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label for="phone_number">phone_number</label>
                <input type="text" name="phone_number" id="phone_number" class="form-control"
                    value="{{ $setting->phone_number ?? '' }}" required>
            </div>
            <div class="form-group">
                <label for="email">email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $setting->email ?? '' }}"
                    required>
            </div>
            <div class="form-group">
                <label for="address">address</label>
                <input type="text" name="address" id="address" class="form-control"
                    value="{{ $setting->address ?? '' }}" required>
            </div>
            <div class="form-group">
                <label for="facebook_url">Facebook URL</label>
                <input type="url" name="facebook_url" id="facebook_url" class="form-control"
                    value="{{ $setting->facebook_url ?? '' }}">
            </div>

            <div class="form-group">
                <label for="instagram_url">Instagram URL</label>
                <input type="url" name="instagram_url" id="instagram_url" class="form-control"
                    value="{{ $setting->instagram_url ?? '' }}">
            </div>

            <div class="form-group">
                <label for="x_url">X (Twitter) URL</label>
                <input type="url" name="x_url" id="x_url" class="form-control"
                    value="{{ $setting->x_url ?? '' }}">
            </div>

            <div class="form-group">
                <label for="linkedin_url">LinkedIn URL</label>
                <input type="url" name="linkedin_url" id="linkedin_url" class="form-control"
                    value="{{ $setting->linkedin_url ?? '' }}">
            </div>


            <div class="form-group">
                <label for="google_map_url">Google map url</label>
                <textarea name="google_map_url" id="google_map_url" class="form-control" rows="4" required>{{ $setting->google_map_url ?? '' }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Setting</button>
        </form>
    </div>
@endsection
