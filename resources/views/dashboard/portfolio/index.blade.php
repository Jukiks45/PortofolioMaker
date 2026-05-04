@extends('layouts.dashboard')

@section('title', 'My Portfolio')

@section('content')

    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">My Portfolio</h2>
                <p class="text-muted mb-0">
                    Manage your created portfolios.
                </p>
            </div>

            <a href="{{ route('portfolio.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create Portfolio
            </a>
        </div>


        <!-- Portfolio Grid -->
        <div class="row g-4">

            @forelse($portfolios ?? [] as $portfolio)
                <!-- Portfolio Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="card shadow-sm border-0 h-100">

                        <a href="{{ route('portfolio.website', $portfolio->slug) }}" target="_blank">
                            <img src="{{ $portfolio->template && $portfolio->template->image_path
                                ? asset('storage/' . $portfolio->template->image_path)
                                : 'https://placehold.co/600x400' }}"
                                class="card-img-top" alt="Portfolio Preview">
                        </a>

                        <div class="card-body">

                            <h5 class="fw-semibold mb-1">
                                <a href="{{ route('portfolio.website', $portfolio->slug) }}" target="_blank" class="text-decoration-none text-dark">
                                    {{ $portfolio->title ?? '-' }}
                                </a>
                            </h5>

                            <p class="text-muted small mb-1">
                                Template: {{ optional($portfolio->template)->title ?? 'No Template' }}
                            </p>

                            <p class="small mb-2">
                                <span class="text-muted">link website:</span> 
                                <a href="{{ route('portfolio.website', $portfolio->slug) }}" target="_blank" class="text-primary text-decoration-none">
                                    {{ route('portfolio.website', $portfolio->slug) }}
                                </a>
                            </p>

                            <p class="text-muted small mb-3">
                                Last updated: {{ $portfolio->updated_at?->diffForHumans() ?? '-' }}
                            </p>

                            <div class="d-flex gap-2 flex-wrap">

                                <button class="btn btn-outline-primary btn-sm btn-preview"
                                    data-url="{{ route('portfolio.render', $portfolio->id) }}">
                                    <i class="fas fa-eye"></i> Preview & Download
                                </button>

                                <button class="btn btn-outline-secondary btn-sm btn-modal"
                                    data-url="/portfolio/{{ $portfolio->id }}/edit-partial" data-title="Edit Portfolio">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <button
                                    class="btn btn-outline-danger btn-sm btn-delete"
                                    data-id="{{ $portfolio->id }}">
                                    <i class="fas fa-trash"></i> Delete
                                </button>

                            </div>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12">
                    <p class="text-muted">Belum ada portfolio</p>
                </div>
            @endforelse

        </div>

    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Preview Portfolio</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-0">

                    <!-- LOADING -->
                    <div id="previewLoader" class="text-center p-5">
                        Loading preview...
                    </div>

                    <!-- IFRAME -->
                    <iframe id="previewFrame" style="width:100%; height:80vh; border:none; display:none;">
                    </iframe>

                </div>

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const modalEl = document.getElementById('previewModal');
            const modal = new bootstrap.Modal(modalEl);

            const frame = document.getElementById('previewFrame');
            const loader = document.getElementById('previewLoader');

            document.querySelectorAll('.btn-preview').forEach(btn => {
                btn.addEventListener('click', function() {

                    const url = this.dataset.url;

                    // reset
                    frame.style.display = 'none';
                    loader.style.display = 'block';

                    frame.src = url;

                    modal.show();

                    // ⏱ fallback 2 detik
                    setTimeout(() => {
                        loader.style.display = 'none';
                        frame.style.display = 'block';
                    }, 2000);
                });
            });

            // ✅ kalau load lebih cepat dari 2 detik
            frame.addEventListener('load', function() {
                loader.style.display = 'none';
                frame.style.display = 'block';
            });

            // reset saat close
            modalEl.addEventListener('hidden.bs.modal', function() {
                frame.src = '';
            });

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
                            // Gunakan range untuk mengeksekusi script dalam HTML yang dimuat
                            const range = document.createRange();
                            range.selectNode(editModalBody);
                            const fragment = range.createContextualFragment(html);
                            editModalBody.innerHTML = '';
                            editModalBody.appendChild(fragment);

                            // Re-bind form submission untuk AJAX
                            const form = editModalBody.querySelector('form');
                            if (form) {
                                form.addEventListener('submit', function(e) {
                                    e.preventDefault();
                                    const formData = new FormData(this);

                                    // Indikasi loading pada tombol submit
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


                        })
                        .catch(err => {
                            console.error(err);
                            editModalBody.innerHTML = '<div class="alert alert-danger">Gagal memuat editor.</div>';
                        });
                });
            });

            // Delete button with SweetAlert
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {

                    const id = this.dataset.id;

                    Swal.fire({
                        title: 'Yakin?',
                        text: "Portfolio akan dihapus permanen",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {

                        if (result.isConfirmed) {

                            fetch(`/portfolio/${id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(res => res.json())
                            .then(() => {

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: 'Portfolio berhasil dihapus',
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // 🔥 hapus card dari UI (tanpa reload)
                                btn.closest('.col-lg-4').remove();

                            })
                            .catch(() => {
                                Swal.fire('Error', 'Gagal menghapus data', 'error');
                            });

                        }

                    });

                });
            });

        });
    </script>

@endsection
