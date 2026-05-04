@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')

<div class="row g-4">

    {{-- WELCOME CARD --}}
    <div class="col-12">
        <div class="dashboard-card welcome-card">
            <div>
                <h4 class="mb-1">
                    Halo, {{ auth()->user()->name ?? 'User' }} 👋
                </h4>
                <p class="text-muted mb-0" style="font-size:.9rem;">
                    Kelola portfolio Anda dan buat CV profesional dengan mudah.
                </p>
            </div>
            <a href="{{ route('portfolio.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Portfolio
            </a>
        </div>
    </div>

    {{-- STATS --}}
    <div class="col-md-4 col-6">
        <x-stat-card
            icon="fas fa-briefcase"
            color="primary"
            :value="$totalPortfolio ?? 0"
            label="Total Portfolio"
        />
    </div>
    <div class="col-md-4 col-6">
        <x-stat-card
            icon="fas fa-download"
            color="success"
            :value="$totalDownload ?? 0"
            label="Total Download"
        />
    </div>
    <div class="col-md-4 col-12">
        <x-stat-card
            icon="fas fa-eye"
            color="warning"
            :value="$totalPreview ?? 0"
            label="Total Preview"
        />
    </div>

</div>

@endsection
