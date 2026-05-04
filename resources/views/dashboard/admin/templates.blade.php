@extends('layouts.dashboard')

@section('title', 'Template Manager')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="header-section">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="header-title mb-1">Template Manager</h4>
                <p class="text-muted mb-0" style="font-size:.85rem;">
                    Kelola template portfolio yang tersedia untuk pengguna.
                </p>
            </div>
            <button class="btn-add-template" data-bs-toggle="modal" data-bs-target="#addTemplateModal">
                <i class="fas fa-plus"></i> Tambah Template
            </button>
        </div>

        {{-- FILTERS --}}
        <div class="filters-container">
            <div class="search-group">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari template...">
                </div>
            </div>
            <div class="filter-group">
                <select class="form-select">
                    <option selected>Semua Kategori</option>
                    <option>Developer</option>
                    <option>Designer</option>
                    <option>Photographer</option>
                    <option>General</option>
                </select>
            </div>
            <div class="filter-group">
                <select class="form-select">
                    <option selected>Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>
        </div>
    </div>

    {{-- TEMPLATE GRID --}}
    <div class="template-grid">
        @forelse($templates as $template)
            <div class="template-card" data-template-id="{{ $template->id }}">
                @if($template->image_path)
                    <img src="{{ asset('storage/' . $template->image_path) }}" class="template-image" alt="{{ $template->title }}" style="object-fit: contain; height: 200px;">
                @else
                    <div class="template-image placeholder-image" style="height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                        <i class="fas fa-image fa-2x"></i>
                    </div>
                @endif
                <div class="template-content">
                    <h5 class="template-title">{{ $template->title }}</h5>
                    <div class="template-meta">
                        <span class="category-badge developer">
                            <i class="fas fa-code"></i> {{ $template->category_name ?? 'General' }}
                        </span>
                        <span class="status-badge {{ $template->status ? 'status-active' : 'status-inactive' }}">
                            <span class="status-indicator"></span> {{ $template->status ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="template-actions">
                        <a href="#" class="btn-template btn-preview"
                            data-bs-toggle="modal" data-bs-target="#previewTemplateModal"
                            data-template-id="{{ $template->id }}"
                            data-template-title="{{ $template->title }}"
                            data-template-image="{{ $template->image_path ? asset('storage/' . $template->image_path) : '' }}">
                            <i class="fas fa-eye"></i> Preview
                        </a>
                        <button class="btn-template btn-edit"
                            data-bs-toggle="modal" data-bs-target="#editTemplateModal"
                            data-template='@json($template)'>
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn-template btn-delete"
                            data-template-id="{{ $template->id }}"
                            data-template-title="{{ $template->title }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada template</h5>
                <p class="text-muted">Upload template pertama Anda untuk memulai.</p>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="pagination-container">
        {{ $templates->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- ======================== MODALS ======================== --}}

{{-- Add Template --}}
<div class="modal fade" id="addTemplateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2 text-primary"></i>Tambah Template Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form class="modal-form" method="POST" action="/admin/templates" enctype="multipart/form-data" id="addTemplateForm" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Template <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                placeholder="Minimal Portfolio" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">Nama template wajib diisi.</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Slug <span class="text-danger">*</span></label>
                            <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                                placeholder="minimal" value="{{ old('slug') }}" required>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">Slug wajib diisi dan unik.</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload File HTML <span class="text-danger">*</span></label>
                            <input type="file" name="html_file" class="form-control @error('html_file') is-invalid @enderror"
                                accept=".html" required>
                            @error('html_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">File HTML wajib diunggah.</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gambar Preview <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                accept="image/*" required>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">Gambar preview wajib diunggah.</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_name" class="form-select @error('category_name') is-invalid @enderror" required>
                                <option value="" disabled {{ old('category_name') ? '' : 'selected' }}>Pilih Kategori</option>
                                <option value="Developer" {{ old('category_name') == 'Developer' ? 'selected' : '' }}>Developer</option>
                                <option value="Designer" {{ old('category_name') == 'Designer' ? 'selected' : '' }}>Designer</option>
                                <option value="Photographer" {{ old('category_name') == 'Photographer' ? 'selected' : '' }}>Photographer</option>
                                <option value="General" {{ old('category_name') == 'General' ? 'selected' : '' }}>General</option>
                            </select>
                            @error('category_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">Silakan pilih kategori template.</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">Pilih status template.</div>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" type="submit" form="addTemplateForm">
                    <i class="fas fa-save me-1"></i> Simpan Template
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Preview Template --}}
<div class="modal fade" id="previewTemplateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2 text-primary"></i>Preview Template
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-2">
                <div style="background:#f8fafc;border-radius:12px;overflow:hidden;text-align:center;">
                    <img id="previewImage"
                        style="max-width:100%;max-height:70vh;object-fit:contain;display:block;margin:auto;"
                        alt="Template Preview">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Edit Template --}}
<div class="modal fade" id="editTemplateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2" style="color:#d97706;"></i>Edit Template
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editTemplateForm" novalidate>
                    <input type="hidden" id="editTemplateId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Template <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Minimal Portfolio" required>
                            <div class="invalid-feedback">Nama template wajib diisi.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Slug <span class="text-danger">*</span></label>
                            <input type="text" name="slug" class="form-control" placeholder="minimal" required>
                            <div class="invalid-feedback">Slug wajib diisi dan unik.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ganti File HTML</label>
                            <input type="file" name="html_file" class="form-control" accept=".html">
                            <div class="small text-muted mt-1">Kosongkan jika tidak ingin mengubah file HTML.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ganti Gambar Preview</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div class="small text-muted mt-1">Kosongkan jika tidak ingin mengubah gambar.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_name" class="form-select" required>
                                <option value="Developer">Developer</option>
                                <option value="Designer">Designer</option>
                                <option value="Photographer">Photographer</option>
                                <option value="General">General</option>
                            </select>
                            <div class="invalid-feedback">Silakan pilih kategori template.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <div class="invalid-feedback">Silakan pilih status template.</div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" type="submit" form="editTemplateForm">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>



@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editTemplateModal = document.getElementById('editTemplateModal');

            // Handle Edit Template Modal
            if (editTemplateModal) {
                editTemplateModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const data = JSON.parse(button.getAttribute('data-template'));

                    document.getElementById('editTemplateId').value = data.id;
                    document.querySelector('#editTemplateForm input[name="title"]').value = data.title;
                    document.querySelector('#editTemplateForm input[name="slug"]').value = data.slug;
                    document.querySelector('#editTemplateForm select[name="status"]').value =
                        data.status == 1 ? 'active' : 'inactive';
                    document.querySelector('#editTemplateForm select[name="category_name"]').value = data.category_name || 'General';
                });
            }

            // Handle Add Template Form Submit (Client-side validation)
            const addTemplateForm = document.getElementById('addTemplateForm');
            if (addTemplateForm) {
                addTemplateForm.addEventListener('submit', function(e) {
                    if (!this.checkValidity()) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                    this.classList.add('was-validated');
                });
            }

            // Handle Edit Template Form Submit
            const editForm = document.getElementById('editTemplateForm');
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    if (!this.checkValidity()) {
                        e.stopPropagation();
                        this.classList.add('was-validated');
                        return;
                    }

                    const id = document.getElementById('editTemplateId').value;

                    // Reset validation state
                    this.classList.remove('was-validated');
                    this.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

                    fetch(`/admin/templates/${id}`, {
                            method: 'POST', // Use POST with _method PUT for FormData
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: (function() {
                                const fd = new FormData(editForm);
                                fd.append('_method', 'PUT');
                                return fd;
                            })()
                        })
                        .then(async res => {
                            const data = await res.json();
                            if (res.status === 422) {
                                // Handle validation errors
                                Object.keys(data.errors).forEach(key => {
                                    const input = editForm.querySelector(`[name="${key}"]`);
                                    if (input) {
                                        input.classList.add('is-invalid');
                                        const feedback = input.nextElementSibling;
                                        if (feedback && feedback.classList.contains('invalid-feedback')) {
                                            feedback.textContent = data.errors[key][0];
                                        }
                                    }
                                });
                                throw new Error('Validation failed');
                            }
                            if (!res.ok) throw new Error(data.message || 'Gagal update template');
                            return data;
                        })
                        .then(res => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Template berhasil diupdate',
                                timer: 1500,
                                showConfirmButton: false
                            });

                            const row = document.querySelector(`[data-template-id="${id}"]`);
                            if (row) {
                                // Update title
                                const titleEl = row.querySelector('.template-title');
                                if (titleEl) titleEl.textContent = editForm.querySelector('input[name="title"]').value;

                                // 🔥 Update image with cache busting
                                const imgEl = row.querySelector('.template-image');
                                if (imgEl && res.image_url) {
                                    imgEl.src = res.image_url + '?t=' + new Date().getTime();
                                }

                                // Update preview button data attribute
                                const previewBtn = row.querySelector('.btn-preview');
                                if (previewBtn && res.image_url) {
                                    previewBtn.setAttribute('data-template-image', res.image_url);
                                }
                            }

                            bootstrap.Modal.getInstance(editTemplateModal).hide();
                        })
                        .catch(error => {
                            if (error.message !== 'Validation failed') {
                                console.error('ERROR DETAIL:', error);
                                Swal.fire('Error', error.message || 'Gagal update template', 'error');
                            }
                        });
                });
            }
        });

        // Handle Delete Template with SweetAlert
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.templateId;
                const title = this.dataset.templateTitle;

                Swal.fire({
                    title: 'Hapus Template?',
                    text: `Template "${title}" akan dihapus permanen!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/admin/templates/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => {
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            return res.json();
                        })
                        .then(res => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Template berhasil dihapus',
                                timer: 1500,
                                showConfirmButton: false
                            });

                            // 🔥 hapus dari UI
                            const row = document.querySelector(`[data-template-id="${id}"]`);
                            if (row) row.remove();
                        })
                        .catch(error => {
                            console.error('DELETE ERROR:', error);
                            Swal.fire('Error', 'Gagal hapus template', 'error');
                        });
                    }
                });
            });
        });

        // Handle Preview Template Modal
        const previewModal = document.getElementById('previewTemplateModal');

        if (previewModal) {
            previewModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;

                const image = button.getAttribute('data-template-image');

                const imgEl = document.getElementById('previewImage');

                if (imgEl) {
                    imgEl.src = image || '/images/no-image.png';
                }
            });
        }
    </script>
@endpush
