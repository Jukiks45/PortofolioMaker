@extends('layouts.dashboard')

@section('title', 'Settings')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="mb-4">
        <h2 class="fw-bold">Account Settings</h2>
        <p class="text-muted mb-0">
            Manage your account settings and security.
        </p>
    </div>


    <div class="row g-4">

        <!-- Account Information -->
        <div class="col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="fw-semibold mb-3">
                        Account Information
                    </h5>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Your name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="email@example.com" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>

                    </form>

                </div>
            </div>

        </div>


        <!-- Change Password -->
        <div class="col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="fw-semibold mb-3">
                        Change Password
                    </h5>

                    <form action="{{ route('settings.password') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Update Password
                        </button>

                    </form>

                </div>
            </div>

        </div>


        <!-- Danger Zone -->
        <div class="col-12">

            <div class="card border-danger shadow-sm">
                <div class="card-body">

                    <h5 class="fw-semibold text-danger mb-2">
                        Danger Zone
                    </h5>

                    <p class="text-muted">
                        Deleting your account will permanently remove all your portfolios.
                    </p>

                    <form action="{{ route('settings.delete') }}" method="POST" id="deleteAccountForm">
                        @csrf
                        <button type="button" class="btn btn-danger" onclick="confirmDeleteAccount()">
                            Delete Account
                        </button>
                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

<script>
function confirmDeleteAccount() {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone. All your portfolios will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteAccountForm').submit();
        }
    });
}
</script>

    </div>

</div>

@endsection
