@extends('layouts.app')

@section('title', 'E Paper | Prakash Prabhaw News')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/Epaper/Epaper.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
@endpush

@section('content')

@php
    $editions = [
        ['2026-10-31', '31', 'आज का अंक', '1585829365295-ab7cd400c167'],
        ['2026-10-30', '30', 'मुख्य संस्करण', '1504711434969-e33886168f5c'],
        ['2026-10-29', '29', 'मुख्य संस्करण', '1495020689067-958852a7765e'],
        ['2026-10-28', '28', 'मुख्य संस्करण', '1476242906366-d8eb64c2f661'],
        ['2026-10-27', '27', 'मुख्य संस्करण', '1478760329108-5c3ed9d495a0'],
        ['2026-10-26', '26', 'मुख्य संस्करण', '1503694978374-8a2fa686963a'],
    ];
@endphp

    <section class="page-banner">
        <img class="banner-img" src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80" alt="Prakash Prabhaw News E-Paper" />
        <div class="container">
            <div class="banner-copy">
                <nav class="page-crumb" aria-label="Breadcrumb">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="crumb-separator" aria-hidden="true">/</li>
                        <li><a href="{{ url('Epaper') }}" class="active" aria-current="page">E-Paper</a></li>
                    </ul>
                </nav>
                <h1>E-Paper</h1>
                <p>Read today's newspaper and explore previous editions of Prakash Prabhaw News.</p>
            </div>
        </div>
    </section>

    <section class="epaper-strip">
        <div class="container">
            <form class="form strip-form" action="{{ url('Epaper') }}" method="get" novalidate>
                <div class="strip-wrap">
                    <div class="filter-chips">
                        <a href="{{ url('Epaper') }}" class="chip active">सभी</a>
                        <a href="{{ url('Epaper') }}?range=1" class="chip">आज</a>
                        <a href="{{ url('Epaper') }}?range=3" class="chip">पिछले 3 दिन</a>
                        <a href="{{ url('Epaper') }}?range=7" class="chip">पिछले 7 दिन</a>
                    </div>
                    <div class="strip-fields">
                        <div class="form-group has-icon calender-icon">
                            <input type="date" name="from" id="fromDate" required />
                            <label for="fromDate">From Date</label>
                        </div>
                        <div class="form-group has-icon calender-icon">
                            <input type="date" name="to" id="toDate" required />
                            <label for="toDate">To Date</label>
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="ep-btn solid">Apply</button>
                        <a href="{{ url('Epaper') }}" class="ep-btn line">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="epaper-secB">
        <div class="container">
            <div class="heading"><h3>आज का <span>ई-पेपर</span></h3></div>
            <div class="today-card">
                <div class="today-media">
                    <span class="today-label"><i class="fa-solid fa-newspaper" aria-hidden="true"></i> TODAY'S EDITION</span>
                    <a href="{{ url('epaper-view') }}" class="today-cover" aria-label="आज का ई-पेपर पढ़ें">
                        <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=800&h=1067&q=80" alt="Prakash Prabhaw News आज का अंक" loading="lazy" />
                    </a>
                </div>
                <div class="today-text">
                    <span class="kicker">TODAY'S EDITION</span>
                    <h2>Prakash Prabhaw News – आज का अंक</h2>
                    <ul class="today-meta">
                        <li><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> 31 अक्टूबर 2026</li>
                        <li><i class="fa-regular fa-newspaper" aria-hidden="true"></i> हिंदी समाचार पत्र</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> आज का संस्करण</li>
                    </ul>
                    <p>देश और दुनिया की ताज़ा खबरें, राजनीति, मनोरंजन, खेल और स्थानीय समाचार अब पढ़ें एक ही जगह। Prakash Prabhaw News का आज का डिजिटल संस्करण पढ़ें।</p>
                    <div class="today-actions">
                        <a href="{{ url('epaper-view') }}" class="ep-btn solid"><i class="fa-solid fa-book-open" aria-hidden="true"></i> पढ़ें पूरा ई-पेपर</a>
                        <a href="{{ asset('downloads/epaper-31-10-2026.pdf') }}" class="ep-btn line" download><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> डाउनलोड PDF</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="epaper-secC">
        <div class="container">
            <div class="heading">
                <h3>पिछले <span>ई-पेपर</span></h3>
                <p>अपने पसंदीदा पुराने संस्करण पढ़ें और पिछले दिनों की प्रमुख खबरों से जुड़े रहें।</p>
            </div>
            <p class="edition-count">कुल <strong>{{ count($editions) }}</strong> संस्करण मिले</p>
            <div class="edition-grid">
                @foreach ($editions as [$date, $day, $name, $image])
                    <article class="edition-card">
                        <a href="{{ url('epaper-view') }}?date={{ $date }}" class="edition-img" aria-label="{{ $day }} अक्टूबर 2026 का ई-पेपर">
                            <img src="https://images.unsplash.com/photo-{{ $image }}?auto=format&fit=crop&w=600&h=800&q=80" alt="Prakash Prabhaw News {{ $day }} अक्टूबर 2026" loading="lazy" />
                        </a>
                        <div class="edition-body">
                            <span class="edition-date"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i>{{ $day }} अक्टूबर 2026</span>
                            <h4>Prakash Prabhaw News – {{ $name }}</h4>
                            <a href="{{ url('epaper-view') }}?date={{ $date }}" class="edition-link">Read E-Paper</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="edition-more">
                <a href="{{ url('epaper-archive') }}" class="ep-btn solid">View All Editions <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
@endsection