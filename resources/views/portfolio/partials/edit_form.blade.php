<div class="edit-portfolio-form">
    <form id="portfolio-edit-form" action="{{ route('portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- SEKSI KIRI: INFO DASAR --}}
            <div class="col-md-5">
                <div class="card border-0 shadow-sm mb-4" style="background: #f8fafc;">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3" style="color: #1e293b;"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Dasar</h6>
                        
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                <img id="edit-photo-preview" 
                                     src="{{ isset($portfolio->data['profile_photo']) ? asset('storage/' . $portfolio->data['profile_photo']) : 'https://placehold.co/100x100?text=Foto' }}" 
                                     class="rounded-circle shadow-sm" 
                                     style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #fff;">
                                <label for="edit_profile_photo" class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle" style="width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                                    <i class="fas fa-camera" style="font-size:12px;"></i>
                                </label>
                                <input type="file" id="edit_profile_photo" name="profile_photo" class="d-none" accept="image/*">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold mb-1">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $portfolio->data['name'] ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold mb-1">Jabatan</label>
                            <input type="text" name="job_title" class="form-control form-control-sm" value="{{ $portfolio->data['job_title'] ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold mb-1">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ $portfolio->data['email'] ?? '' }}" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold mb-1">Nomor HP</label>
                                <input type="tel" name="phone" class="form-control form-control-sm" value="{{ $portfolio->data['phone'] ?? '' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold mb-1">Lokasi</label>
                                <input type="text" name="location" class="form-control form-control-sm" value="{{ $portfolio->data['location'] ?? '' }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold mb-1">Website / URL</label>
                            <input type="url" name="website" class="form-control form-control-sm" value="{{ $portfolio->data['website'] ?? '' }}">
                        </div>
                        <div class="mt-3">
                            <label class="form-label small fw-bold mb-1">Tentang Saya</label>
                            <textarea name="about" class="form-control form-control-sm" rows="5" style="resize: none;">{{ $portfolio->data['about'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- BAHASA --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0" style="color: #1e293b;"><i class="fas fa-language me-2 text-info"></i>Bahasa</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.7rem;" onclick="addEditItem('edit-language-container')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="edit-language-container">
                            @foreach($portfolio->data['language'] ?? [''] as $i => $val)
                            <div class="row mb-2 item-row">
                                <div class="col-10">
                                    <input type="text" name="language[]" class="form-control form-control-sm" value="{{ $val }}" placeholder="Contoh: Indonesia">
                                </div>
                                <div class="col-2 text-end">
                                    <button type="button" class="btn-remove-item text-danger border-0 bg-transparent p-0 mt-1" onclick="if(document.querySelectorAll('#edit-language-container .item-row').length > 1) this.closest('.item-row').remove()">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- SERTIFIKASI --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0" style="color: #1e293b;"><i class="fas fa-certificate me-2 text-secondary"></i>Sertifikasi</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.7rem;" onclick="addEditItem('edit-certification-container')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="edit-certification-container">
                            @foreach($portfolio->data['certification'] ?? [''] as $i => $val)
                            <div class="row mb-2 item-row">
                                <div class="col-10">
                                    <input type="text" name="certification[]" class="form-control form-control-sm" value="{{ $val }}" placeholder="Nama Sertifikasi">
                                </div>
                                <div class="col-2 text-end">
                                    <button type="button" class="btn-remove-item text-danger border-0 bg-transparent p-0 mt-1" onclick="if(document.querySelectorAll('#edit-certification-container .item-row').length > 1) this.closest('.item-row').remove()">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- KETERAMPILAN --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0" style="color: #1e293b;"><i class="fas fa-star me-2 text-warning"></i>Keterampilan</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.7rem;" onclick="addEditItem('edit-skills-container')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="edit-skills-container">
                            @foreach($portfolio->data['skill_name'] ?? [''] as $i => $skill)
                            <div class="row g-2 mb-2 item-row align-items-center">
                                <div class="col-7">
                                    <input type="text" name="skill_name[]" class="form-control form-control-sm" value="{{ $skill }}" placeholder="Contoh: Laravel">
                                </div>
                                <div class="col-4">
                                    <select name="skill_level[]" class="form-select form-select-sm">
                                        <option value="Pemula" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                        <option value="Menengah" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                        <option value="Mahir" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                                        <option value="Ahli" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Ahli' ? 'selected' : '' }}>Ahli</option>
                                    </select>
                                </div>
                                <div class="col-1 text-end">
                                    <button type="button" class="btn-remove-item text-danger border-0 bg-transparent p-0" onclick="if(document.querySelectorAll('#edit-skills-container .item-row').length > 1) this.closest('.item-row').remove()">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEKSI KANAN: DYNAMIC LISTS --}}
            <div class="col-md-7">
                {{-- PENGALAMAN --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0" style="color: #1e293b;"><i class="fas fa-briefcase me-2 text-success"></i>Pengalaman Kerja</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.7rem;" onclick="addEditItem('edit-experience-container')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="edit-experience-container">
                            @foreach($portfolio->data['experience_company'] ?? [''] as $i => $val)
                            <div class="p-3 border rounded-3 mb-3 position-relative item-row bg-light shadow-none">
                                <button type="button" class="btn-remove-item position-absolute top-0 end-0 p-2 text-danger border-0 bg-transparent" onclick="if(document.querySelectorAll('#edit-experience-container .item-row').length > 1) this.closest('.item-row').remove()">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Perusahaan</label>
                                        <input type="text" name="experience_company[]" class="form-control form-control-sm" value="{{ $val }}" placeholder="Nama Perusahaan">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Jabatan</label>
                                        <input type="text" name="experience_position[]" class="form-control form-control-sm" value="{{ $portfolio->data['experience_position'][$i] ?? '' }}" placeholder="Contoh: Web Developer">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Mulai</label>
                                        <input type="month" name="experience_start_date[]" class="form-control form-control-sm" value="{{ $portfolio->data['experience_start_date'][$i] ?? '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Selesai</label>
                                        <input type="month" name="experience_end_date[]" class="form-control form-control-sm" value="{{ $portfolio->data['experience_end_date'][$i] ?? '' }}">
                                    </div>
                                    <div class="col-12 mt-1">
                                        <textarea name="experience_description[]" class="form-control form-control-sm" placeholder="Jelaskan peran dan tanggung jawab Anda..." rows="2" style="resize: none;">{{ $portfolio->data['experience_description'][$i] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- PENDIDIKAN --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0" style="color: #1e293b;"><i class="fas fa-graduation-cap me-2 text-info"></i>Pendidikan</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.7rem;" onclick="addEditItem('edit-education-container')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="edit-education-container">
                            @foreach($portfolio->data['education_institution'] ?? [''] as $i => $val)
                            <div class="p-3 border rounded-3 mb-3 position-relative item-row">
                                <button type="button" class="btn-remove-item position-absolute top-0 end-0 p-2 text-danger border-0 bg-transparent" onclick="if(document.querySelectorAll('#edit-education-container .item-row').length > 1) this.closest('.item-row').remove()">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="small fw-bold mb-1">Institusi / Universitas</label>
                                        <input type="text" name="education_institution[]" class="form-control form-control-sm" value="{{ $val }}" placeholder="Nama Institusi">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Gelar</label>
                                        <input type="text" name="education_degree[]" class="form-control form-control-sm" value="{{ $portfolio->data['education_degree'][$i] ?? '' }}" placeholder="Contoh: S1">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Jurusan</label>
                                        <input type="text" name="education_field[]" class="form-control form-control-sm" value="{{ $portfolio->data['education_field'][$i] ?? '' }}" placeholder="Contoh: Teknik Informatika">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Tahun Mulai</label>
                                        <input type="number" name="education_start_year[]" class="form-control form-control-sm" value="{{ $portfolio->data['education_start_year'][$i] ?? '' }}" placeholder="YYYY">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Tahun Selesai</label>
                                        <input type="number" name="education_end_year[]" class="form-control form-control-sm" value="{{ $portfolio->data['education_end_year'][$i] ?? '' }}" placeholder="YYYY">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- PROYEK --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0" style="color: #1e293b;"><i class="fas fa-project-diagram me-2 text-danger"></i>Proyek Unggulan</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.7rem;" onclick="addEditItem('edit-projects-container')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="edit-projects-container">
                            @foreach($portfolio->data['project_name'] ?? [''] as $i => $val)
                            <div class="p-3 border rounded-3 mb-3 position-relative item-row">
                                <button type="button" class="btn-remove-item position-absolute top-0 end-0 p-2 text-danger border-0 bg-transparent" onclick="if(document.querySelectorAll('#edit-projects-container .item-row').length > 1) this.closest('.item-row').remove()">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Nama Proyek</label>
                                        <input type="text" name="project_name[]" class="form-control form-control-sm" value="{{ $val }}" placeholder="Judul Proyek">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">URL Proyek</label>
                                        <input type="url" name="project_url[]" class="form-control form-control-sm" value="{{ $portfolio->data['project_url'][$i] ?? '' }}" placeholder="https://...">
                                    </div>
                                    <div class="col-12 mt-1">
                                        <textarea name="project_description[]" class="form-control form-control-sm" placeholder="Jelaskan detail proyek ini..." rows="2" style="resize: none;">{{ $portfolio->data['project_description'][$i] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- REFERENSI --}}
                <div class="card border-0 shadow-sm mb-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0" style="color: #1e293b;"><i class="fas fa-user-friends me-2 text-dark"></i>Referensi</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.7rem;" onclick="addEditItem('edit-reference-container')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="edit-reference-container">
                            @foreach($portfolio->data['reference_name'] ?? [''] as $i => $val)
                            <div class="p-3 border rounded-3 mb-3 position-relative item-row">
                                <button type="button" class="btn-remove-item position-absolute top-0 end-0 p-2 text-danger border-0 bg-transparent" onclick="if(document.querySelectorAll('#edit-reference-container .item-row').length > 1) this.closest('.item-row').remove()">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Nama</label>
                                        <input type="text" name="reference_name[]" class="form-control form-control-sm" value="{{ $val }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Jabatan</label>
                                        <input type="text" name="reference_position[]" class="form-control form-control-sm" value="{{ $portfolio->data['reference_position'][$i] ?? '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">Perusahaan</label>
                                        <input type="text" name="reference_company[]" class="form-control form-control-sm" value="{{ $portfolio->data['reference_company'][$i] ?? '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold mb-1">No. HP</label>
                                        <input type="tel" name="reference_phone[]" class="form-control form-control-sm" value="{{ $portfolio->data['reference_phone'][$i] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top bg-white sticky-bottom pb-2">
            <button type="button" class="btn btn-light px-4 btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary px-4 fw-bold btn-sm">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
    .edit-portfolio-form .form-control-sm, .edit-portfolio-form .form-select-sm {
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        border: 1px solid #e2e8f0;
    }
    .edit-portfolio-form .card {
        border-radius: 12px;
        transition: all 0.2s;
    }
    .edit-portfolio-form .item-row {
        border: 1px solid #f1f5f9;
        background-color: #ffffff;
    }
    .edit-portfolio-form .bg-light {
        background-color: #f8fafc !important;
    }
</style>

<script>
    // Photo preview logic for edit modal
    (function() {
        const photoInput = document.getElementById('edit_profile_photo');
        if (photoInput) {
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const preview = document.getElementById('edit-photo-preview');
                if (file && preview) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        preview.src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    })();

    // Helper for adding dynamic items in edit modal
    function addEditItem(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        const rows = container.querySelectorAll('.item-row');
        if (rows.length > 0) {
            const clone = rows[0].cloneNode(true);
            // Reset values
            clone.querySelectorAll('input, textarea').forEach(el => el.value = '');
            clone.querySelectorAll('select').forEach(el => el.selectedIndex = 0);
            container.appendChild(clone);
        }
    }
</script>
