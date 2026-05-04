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

                    <form action="{{ route('profile.update') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                placeholder="Nama Anda" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                placeholder="email@example.com" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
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
                        Ubah Kata Sandi
                    </h5>

                    <form action="{{ route('settings.password') }}" method="POST" novalidate id="passwordForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" 
                                class="form-control @error('current_password') is-invalid @enderror" 
                                required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Baru</label>
                            <input type="password" name="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Perbarui Kata Sandi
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
        title: 'Apakah Anda yakin?',
        text: "Tindakan ini tidak dapat dibatalkan. Semua portfolio Anda akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteAccountForm').submit();
        }
    });
}

// Force re-populate password fields (browser security sometimes clears them)
// (Removed because we switched to masked text inputs to fix the 'old()' issue)
</script>

    </div>

</div>

@endsection
