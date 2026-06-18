@extends('admin.layouts.layout')

@section('head')
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <style>
        .contact-container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background-color: #f8f9fc;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .contact-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #4e73df;
        }

        .contact-container .contact-item {
            margin-bottom: 15px;
            padding: 15px;
            background: #ffffff;
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .contact-container .contact-item .label {
            font-weight: bold;
            color: #4e73df;
        }

        .contact-container .contact-item .value {
            margin-left: 10px;
            color: #5a5c69;
        }
    </style>
@endsection

@section('content')
    <div class="contact-container">
        <h2>Contact Requests</h2>

        @forelse ($contacts as $contact)
            <div class="contact-item">
                <p><span class="label">Name:</span> <span class="value">{{ $contact->name }}</span></p>
                <p><span class="label">Email:</span> <span class="value">{{ $contact->email }}</span></p>
                <p><span class="label">Phone Number:</span> <span class="value">{{ $contact->phone_number }}</span></p>
                <p><span class="label">Subject:</span> <span class="value">{{ $contact->subject }}</span></p>
                <p><span class="label">Message:</span> <span class="value">{{ $contact->message }}</span></p>
                <p><span class="label">Submitted At:</span> <span
                        class="value">{{ $contact->created_at->format('d M, Y h:i A') }}</span></p>
            </div>
        @empty
            <p>No contact requests found.</p>
        @endforelse

        <div class="pagination-links">
            {{ $contacts->links() }}
        </div>
    </div>
@endsection
