@extends('layouts.dashboard')

@section('title', 'Profile')

@section('content')

    <div class="container-fluid">

        <!-- Page Header -->
        <div class="mb-4">
            <h2 class="fw-bold">Profile</h2>
            <p class="text-muted mb-0">
                Manage your personal profile information.
            </p>
        </div>

        <div class="row g-4">

            <!-- Profile Photo -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        @if($user->avatar)
                            <img src="{{ asset($user->avatar) }}" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;" alt="Profile Photo">
                        @else
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px; font-size: 3rem; font-weight: 700;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif

                        <h5 class="fw-semibold mb-1">
                            {{ $user->name }}
                        </h5>

                        <p class="text-muted small mb-3">
                            {{ $user->job_title ?? 'User' }}
                        </p>

                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('avatar-input').click()">
                            <i class="fas fa-upload"></i> Change Photo
                        </button>
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-semibold mb-3">
                            Personal Information
                        </h5>

                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="avatar" id="avatar-input" class="d-none" accept="image/*" onchange="this.form.submit()">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Job Title</label>
                                    <input type="text" name="job_title" class="form-control" value="{{ $user->job_title }}" placeholder="e.g. Web Developer">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" placeholder="+62...">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control" value="{{ $user->location }}" placeholder="City, Country">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Website</label>
                                    <input type="url" name="website" class="form-control" value="{{ $user->website }}" placeholder="https://yourwebsite.com">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Bio</label>
                                    <textarea name="bio" class="form-control" rows="4" placeholder="Write a short bio...">{{ $user->bio }}</textarea>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary px-4 fw-bold">
                                    <i class="fas fa-save me-1"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
