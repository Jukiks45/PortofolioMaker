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

    {{-- PORTFOLIO LIST --}}
    <div class="col-12">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5 class="mb-0">Portfolio Anda</h5>
                <a href="{{ route('portfolio.create') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-plus me-1"></i> Buat Baru
                </a>
            </div>

            <div class="portfolio-list">
                @forelse($portfolios ?? [] as $portfolio)
                    @include('dashboard.portfolio.partials.item', ['portfolio' => $portfolio])
                @empty
                    <div class="text-center py-4" style="border:1.5px dashed #e2e8f0;border-radius:12px;">
                        <i class="fas fa-briefcase" style="font-size:2rem;color:#c4b5fd;margin-bottom:.75rem;display:block;"></i>
                        <p class="text-muted mb-3" style="font-size:.9rem;">Belum ada portfolio. Yuk buat sekarang!</p>
                        <a href="{{ route('portfolio.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Buat Portfolio
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Edit Portfolio Modal -->
    <div class="modal fade" id="editPortfolioModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalTitle">Edit Portfolio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editModalBody">
                    <div class="text-center p-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Memuat editor...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle Edit Modal
        const editModalEl = document.getElementById('editPortfolioModal');
        const editModal = new bootstrap.Modal(editModalEl);
        const editModalBody = document.getElementById('editModalBody');
        const editModalTitle = document.getElementById('editModalTitle');

        document.querySelectorAll('.btn-modal').forEach(btn => {
            btn.addEventListener('click', function() {
                const url = this.dataset.url;
                const title = this.dataset.title;

                editModalTitle.textContent = title;
                editModalBody.innerHTML = `
                    <div class="text-center p-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Memuat editor...</p>
                    </div>
                `;

                editModal.show();

                fetch(url)
                    .then(res => res.text())
                    .then(html => {
                        const range = document.createRange();
                        range.selectNode(editModalBody);
                        const fragment = range.createContextualFragment(html);
                        editModalBody.innerHTML = '';
                        editModalBody.appendChild(fragment);

                        const form = editModalBody.querySelector('form');
                        if (form) {
                            form.addEventListener('submit', function(e) {
                                e.preventDefault();
                                const formData = new FormData(this);
                                const submitBtn = this.querySelector('button[type="submit"]');
                                const originalBtnHtml = submitBtn.innerHTML;
                                submitBtn.disabled = true;
                                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

                                fetch(this.action, {
                                    method: 'POST', 
                                    body: formData,
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                    }
                                })
                                .then(res => res.json())
                                .then(res => {
                                    if (res.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Berhasil',
                                            text: res.message,
                                            timer: 1500,
                                            showConfirmButton: false
                                        }).then(() => {
                                            location.reload(); 
                                        });
                                        editModal.hide();
                                    }
                                })
                                .catch(err => {
                                    console.error(err);
                                    Swal.fire('Error', 'Gagal memperbarui portfolio', 'error');
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnHtml;
                                });
                            });
                        }
                    });
            });
        });
    });
</script>
@endpush

@endsection
