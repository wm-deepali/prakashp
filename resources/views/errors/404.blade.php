@extends('layouts.app')

@section('title', '404 | Prakash Prabhaw News')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}" />
@endpush

@section('content')
    <section class="comman-banner">
        <img class="banner-bg" src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80" alt="Page not found" />
        <div class="container">
            <div class="bg-wrapper">
                <span class="error-code">404</span>
                <div class="heading">
                    <h1>Page Not Found</h1>
                    <h3>Oops! Something Went Wrong</h3>
                    <p>The page you are looking for may have been moved, renamed or is no longer available. Please go back to the home page or read our latest stories.</p>
                    <div class="btn-group">
                        <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
                        <a href="{{ url('contact') }}" class="btn btn-outline-white">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection