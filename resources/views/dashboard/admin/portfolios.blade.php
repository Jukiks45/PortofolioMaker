@extends('layouts.dashboard')

@section('title', 'Portfolio Manager')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="header-section">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="header-title mb-1">Portfolio Manager</h4>
                    <p class="text-muted mb-0" style="font-size:.85rem;">
                        Kelola semua portfolio yang dibuat oleh pengguna.
                    </p>
                </div>
                <span class="badge rounded-pill px-3 py-2"
                    style="background:#eef2ff;color:#4c2ee6;font-size:.8rem;font-weight:700;">
                    <i class="fas fa-briefcase me-1"></i> {{ $portfolios->total() }} Portfolio
                </span>
            </div>
        </div>

        {{-- SEARCH --}}
        <div class="search-section">
            <div class="search-container">
                <div class="search-group">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control"
                            placeholder="Cari portfolio berdasarkan judul atau pemilik...">
                    </div>
                </div>
                <div class="filter-group" style="min-width:160px;">
                    <select class="form-select"
                        style="border:1.5px solid #e2e8f0;border-radius:10px;font-size:.875rem;padding:.65rem .9rem;">
                        <option selected>Semua Template</option>
                        <option>Minimal</option>
                        <option>Creative</option>
                        <option>Professional</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- PORTFOLIO TABLE --}}
        <div class="user-table-container">
            <div class="table-header">
                <h6>Daftar Portfolio</h6>
                <span style="font-size:.78rem;color:#94a3b8;">Menampilkan {{ $portfolios->count() }} dari
                    {{ $portfolios->total() }} portfolio</span>
            </div>
            <div class="table-responsive">
                <table class="table user-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Portfolio</th>
                            <th>Pemilik</th>
                            <th>Template</th>
                            <th>Dibuat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($portfolios as $p)
                            <tr>
                                <td>
                                    <span
                                        style="font-size:.78rem;font-weight:700;color:#94a3b8;font-family:monospace;">#{{ $p->id }}</span>
                                </td>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($p->title, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="portfolio-title">{{ $p->title }}</div>
                                            <div class="portfolio-description">
                                                {{ $p->data['about'] ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="meta-item">
                                        <i class="fas fa-user"></i>
                                        {{ $p->user->name ?? 'Guest' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="portfolio-template">
                                        <i class="fas fa-palette"></i>
                                        {{ $p->template->title ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="join-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        {{ $p->created_at->format('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="#" class="btn-action btn-view" 
                                            data-id="{{ $p->id }}"
                                            data-title="{{ $p->title }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewPortfolioModal">
                                            <i class="fas fa-eye"></i>
                                            <span class="btn-label">Lihat & Unduh</span>
                                        </a>
                                        <button class="btn-action btn-delete" data-id="{{ $p->id }}" data-title="{{ $p->title }}">
                                            <i class="fas fa-trash"></i>
                                            <span class="btn-label">Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada portfolio
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="pagination-container">
            {{ $portfolios->links('pagination::bootstrap-5') }}
        </div>

    </div>

    {{-- Hidden Form for Delete --}}
    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    {{-- ======================== MODALS ======================== --}}

    {{-- View Portfolio Modal --}}
    <div class="modal fade" id="viewPortfolioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header border-0 bg-white py-3 px-4">
                    <h5 class="modal-title d-flex align-items-center" style="font-weight: 700; color: #1e293b;">
                        <div class="bg-primary text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="d-flex flex-column">
                            <span style="font-size: 1.1rem;" id="modalTitleDisplay">Preview Portfolio</span>
                            <span class="text-muted" style="font-size: 0.75rem; font-weight: 400;">Live Template View</span>
                        </div>
                    </h5>
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body p-0 bg-light" style="height: 80vh; position: relative;">
                    <div id="iframeLoader" class="position-absolute top-50 start-50 translate-middle text-center">
                        <div class="spinner-border text-primary mb-2" role="status"></div>
                        <p class="text-muted small">Memuat pratinjau...</p>
                    </div>
                    <iframe id="portfolioPreviewFrame" src="" frameborder="0" 
                        style="width: 100%; height: 100%; position: relative; z-index: 2; opacity: 0; transition: opacity 0.3s;"></iframe>
                </div>
            </div>
        </div>
    </div>



    @push('scripts')
        <script>
            // View Portfolio Modal
            document.querySelectorAll('.btn-view').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const title = this.dataset.title;
                    
                    // Set basic info
                    document.getElementById('modalTitleDisplay').innerText = title;
                    
                    // Reset iframe & loader
                    const frame = document.getElementById('portfolioPreviewFrame');
                    const loader = document.getElementById('iframeLoader');
                    frame.style.opacity = '0';
                    loader.style.display = 'block';
                    
                    // Set URLs
                    frame.src = `/portfolio/${id}/render`;

                    // Handle iframe load
                    frame.onload = function() {
                        frame.style.opacity = '1';
                        loader.style.display = 'none';
                    };
                });
            });

            // Delete Portfolio with SweetAlert
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const title = this.dataset.title;

                    Swal.fire({
                        title: 'Hapus Portfolio?',
                        text: `Portfolio "${title}" akan dihapus permanen!`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById('deleteForm');
                            form.action = `/admin/portfolios/${id}`;
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endpush

@endsection
