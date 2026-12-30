@extends('layouts.app')

@section('title', 'Thanks | Prakash Prabhaw News')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}" />
@endpush

@section('content')
    <section class="comman-banner">
        <img class="banner-bg" src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80" alt="Thank you" />
        <div class="container">
            <div class="bg-wrapper">
                <span class="status-icon success">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M5 12l5 5L20 7"></path>
                    </svg>
                </span>
                <div class="heading">
                    <h1>Thank You</h1>
                    <h3>Your Message Has Been Sent</h3>
                    <p>Thank you for contacting PPN NEWS. Our team will review your message and reply within 24 to 48 hours.</p>
                    <div class="btn-group">
                        <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
                        <a href="{{ url('blog') }}" class="btn btn-outline-white">Read Latest Stories</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection