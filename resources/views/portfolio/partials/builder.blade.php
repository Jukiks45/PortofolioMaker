<style>
    /* 1. Sembunyikan tanda centang hijau untuk SEMUA input secara default di was-validated */
    .was-validated .form-control:valid,
    .was-validated .form-select:valid {
        border-color: #dee2e6 !important;
        background-image: none !important;
    }

    /* 2. Hanya tampilkan warna HIJAU jika input teks sudah diisi (bukan placeholder) */
    .was-validated .form-control:valid:not(:placeholder-shown) {
        border-color: #198754 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e") !important;
    }


    /* 4. Pastikan input yang INVALID tetap MERAH */
    .was-validated .form-control:invalid,
    .was-validated .form-control:invalid:focus,
    .was-validated .form-select:invalid {
        border-color: #dc3545 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right calc(0.375em + 0.1875rem) center !important;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem) !important;
    }

    /* 5. OVERRIDE: Pastikan DATE/MONTH tetap netral meskipun valid */
    .was-validated .form-control[type="month"]:valid,
    .was-validated .form-control[type="date"]:valid,
    .was-validated .form-control[type="number"]:valid,
    .was-validated select.form-select:valid {
        border-color: #dee2e6 !important;
        background-image: none !important;
        box-shadow: none !important;
    }
</style>
<div class="form-container">

    {{-- WIZARD --}}
    <div class="wizard-steps">
        <div class="wizard-step active">
            <div class="wizard-circle">1</div>
            <p>Isi Data</p>
        </div>
        <div class="wizard-step">
            <div class="wizard-circle">2</div>
            <p>Pilih Template</p>
        </div>
        <div class="wizard-step">
            <div class="wizard-circle">3</div>
            <p>Preview</p>
        </div>
        <div class="wizard-step">
            <div class="wizard-circle">4</div>
            <p>Download</p>
        </div>
    </div>

    {{-- FORM HEADER --}}
    <div class="form-header">
<h2>
    @if(isset($portfolio))
        <i class="fas fa-edit me-2"></i>Edit Portfolio
    @else
        <i class="fas fa-user-plus me-2"></i>Buat Portfolio Baru
    @endif
</h2>
        <p>Isi data diri Anda untuk membuat portfolio profesional</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Terjadi kesalahan!</strong>
            </div>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="portfolio-form"
        action="{{ isset($portfolio) ? (auth()->check() ? route('portfolio.update', $portfolio->id) : route('guest.portfolio.update', $portfolio->id)) : route('portfolio.store') }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate>

        @csrf

        @if(isset($portfolio))
            @method('PUT')
        @endif

        @if(isset($selectedTemplateId))
            <input type="hidden" name="template_id" value="{{ $selectedTemplateId }}">
        @endif

        {{-- ===== INFORMASI DASAR ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-user"></i>Informasi Dasar</h4>

            {{-- Foto Profil --}}
            <div class="mb-3">
                <label class="form-label" style="font-size:.82rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#475569;">
                    Foto Profil <span class="text-danger">*</span>
                </label>
                <input type="file" class="form-control @error('profile_photo') is-invalid @enderror" 
                    id="profile_photo" name="profile_photo" accept="image/*"
                    @if(!isset($portfolio->data['profile_photo']) && !auth()->user()?->avatar) required @endif>
                @error('profile_photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @else
                    <div class="invalid-feedback">Foto profil wajib diunggah agar CV terlihat profesional.</div>
                @enderror
                @php
                    $photoPath = $portfolio->data['profile_photo'] ?? null;
                    if (!$photoPath && auth()->user()?->avatar) {
                        $photoPath = auth()->user()->avatar;
                        echo '<input type="hidden" name="use_avatar" value="1">';
                    }
                    
                    $fullUrl = null;
                    if ($photoPath) {
                        if (str_starts_with($photoPath, 'profiles/')) {
                            $fullUrl = asset('storage/' . $photoPath);
                        } else {
                            $fullUrl = asset($photoPath);
                        }
                    }
                @endphp
                
                <img id="photo-preview" src="{{ $fullUrl }}" alt="Photo preview" style="display: {{ $fullUrl ? 'block' : 'none' }};">
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                            placeholder="Nama Lengkap" required
                            value="{{ old('name', $portfolio->data['name'] ?? (auth()->user()->name ?? '')) }}">
                        <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="invalid-feedback">
                            @error('name') {{ $message }} @else Nama Lengkap wajib diisi. @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control @error('job_title') is-invalid @enderror" id="job_title" name="job_title"
                            placeholder="Jabatan" required
                            value="{{ old('job_title', $portfolio->data['job_title'] ?? (auth()->user()->job_title ?? '')) }}">
                        <label for="job_title">Jabatan / Pekerjaan <span class="text-danger">*</span></label>
                        <div class="invalid-feedback">
                            @error('job_title') {{ $message }} @else Jabatan wajib diisi. @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                            placeholder="Email" required
                            value="{{ old('email', $portfolio->data['email'] ?? (auth()->user()->email ?? '')) }}">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <div class="invalid-feedback">
                            @error('email') {{ $message }} @else Email valid wajib diisi. @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                            placeholder="Nomor HP"
                            value="{{ old('phone', $portfolio->data['phone'] ?? (auth()->user()->phone ?? '')) }}">
                        <label for="phone">Nomor HP</label>
                        <div class="invalid-feedback">
                            @error('phone') {{ $message }} @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location"
                            placeholder="Lokasi"
                            value="{{ old('location', $portfolio->data['location'] ?? (auth()->user()->location ?? '')) }}">
                        <label for="location">Lokasi</label>
                        <div class="invalid-feedback">
                            @error('location') {{ $message }} @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website"
                            placeholder="Website"
                            value="{{ old('website', $portfolio->data['website'] ?? (auth()->user()->website ?? '')) }}">
                        <label for="website">Website / Portfolio URL</label>
                        <div class="invalid-feedback">
                            @error('website') {{ $message }} @else Gunakan format URL yang valid (http/https). @enderror
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control @error('about') is-invalid @enderror" id="about" name="about"
                            placeholder="Tentang Saya" required style="height:110px;">{{ old('about', $portfolio->data['about'] ?? (auth()->user()->bio ?? '')) }}</textarea>
                        <label for="about">Tentang Saya <span class="text-danger">*</span></label>
                        <div class="invalid-feedback">
                            @error('about') {{ $message }} @else Tentang Saya wajib diisi agar CV tidak terlihat kosong. @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== PENDIDIKAN ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-graduation-cap"></i>Pendidikan</h4>
            
            @error('education_institution')
            <div class="alert alert-warning py-2 small mb-3">
                <i class="fas fa-info-circle me-1"></i> {{ $message }}
            </div>
            @enderror

<div id="education-container">
    @foreach(old('education_institution', $portfolio->data['education_institution'] ?? ['']) as $i => $val)
    <div class="education-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control @error('education_institution') is-invalid @enderror" 
                        name="education_institution[]" placeholder="Institusi"
                        value="{{ old('education_institution.' . $i, $portfolio->data['education_institution'][$i] ?? '') }}">
                    <label>Institusi / Universitas</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="education_degree[]" placeholder="Gelar"
                        value="{{ old('education_degree.' . $i, $portfolio->data['education_degree'][$i] ?? '') }}">
                    <label>Gelar</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" class="form-control" name="education_field[]" placeholder="Jurusan"
                        value="{{ old('education_field.' . $i, $portfolio->data['education_field'][$i] ?? '') }}">
                    <label>Jurusan</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="number" class="form-control" name="education_start_year[]" placeholder="Tahun Mulai"
                        value="{{ old('education_start_year.' . $i, $portfolio->data['education_start_year'][$i] ?? '') }}">
                    <label>Tahun Mulai</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="number" class="form-control" name="education_end_year[]" placeholder="Tahun Selesai"
                        value="{{ old('education_end_year.' . $i, $portfolio->data['education_end_year'][$i] ?? '') }}">
                    <label>Tahun Selesai</label>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
            <button type="button" class="add-item-btn" onclick="addEducation()">
                <i class="fas fa-plus"></i> Tambah Pendidikan
            </button>
        </div>

        {{-- ===== PENGALAMAN KERJA ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-briefcase"></i>Pengalaman Kerja</h4>
<div id="experience-container">
    @php $experiences = old('experience_company', $portfolio->data['experience_company'] ?? ['']); @endphp
    @foreach($experiences as $i => $val)
    <div class="experience-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control @error('education_institution') is-invalid @enderror" 
                        name="experience_company[]" placeholder="Perusahaan"
                        value="{{ old('experience_company.' . $i, $val) }}">
                    <label>Perusahaan</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="experience_position[]" placeholder="Jabatan"
                        value="{{ old('experience_position.' . $i, $portfolio->data['experience_position'][$i] ?? '') }}">
                    <label>Jabatan</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" class="form-control" name="experience_location[]" placeholder="Lokasi"
                        value="{{ old('experience_location.' . $i, $portfolio->data['experience_location'][$i] ?? '') }}">
                    <label>Lokasi</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="month" class="form-control" name="experience_start_date[]" placeholder="Mulai"
                        value="{{ old('experience_start_date.' . $i, $portfolio->data['experience_start_date'][$i] ?? '') }}">
                    <label>Tanggal Mulai</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="month" class="form-control" name="experience_end_date[]" placeholder="Selesai"
                        value="{{ old('experience_end_date.' . $i, $portfolio->data['experience_end_date'][$i] ?? '') }}">
                    <label>Tanggal Selesai</label>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating">
                    <textarea class="form-control" name="experience_description[]" placeholder="Deskripsi" style="height:90px;">{{ old('experience_description.' . $i, $portfolio->data['experience_description'][$i] ?? '') }}</textarea>
                    <label>Deskripsi Pekerjaan</label>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
            <button type="button" class="add-item-btn" onclick="addExperience()">
                <i class="fas fa-plus"></i> Tambah Pengalaman
            </button>
        </div>

        {{-- ===== KETERAMPILAN ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-star"></i>Keterampilan</h4>
            <div id="skills-container">
                @php $skills = old('skill_name', $portfolio->data['skill_name'] ?? ['']); @endphp
                @foreach($skills as $i => $skill)
                <div class="skill-item">
                    @if($i > 0)
                    <button type="button" class="remove-item" onclick="removeItem(this)">
                        <i class="fas fa-times"></i>
                    </button>
                    @endif
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="form-floating">
                                <input type="text" class="form-control @if($i == 0) @error('skill_name.0') is-invalid @enderror @endif" 
                                    name="skill_name[]" placeholder="Nama"
                                    @if($i == 0) required @endif
                                    value="{{ old('skill_name.' . $i, $skill) }}">
                                <label>Nama Keterampilan @if($i == 0) <span class="text-danger">*</span> @endif</label>
                                @if($i == 0)
                                <div class="invalid-feedback">
                                    @error('skill_name.0') {{ $message }} @else Minimal harus ada 1 keterampilan agar CV menarik. @enderror
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select class="form-select" name="skill_level[]">
                                    @php $level = old('skill_level.' . $i, $portfolio->data['skill_level'][$i] ?? 'Menengah'); @endphp
                                    <option value="Pemula" {{ $level == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                    <option value="Menengah" {{ $level == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                    <option value="Mahir" {{ $level == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                                    <option value="Ahli" {{ $level == 'Ahli' ? 'selected' : '' }}>Ahli</option>
                                </select>
                                <label>Tingkat</label>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="add-item-btn" onclick="addSkill()">
                <i class="fas fa-plus"></i> Tambah Keterampilan
            </button>
        </div>

        {{-- ===== BAHASA ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-language"></i>Bahasa</h4>
<div id="language-container">
    @foreach($portfolio->data['language'] ?? [''] as $i => $val)
    <div class="language-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="form-floating">
            <input type="text" class="form-control" name="language[]" placeholder="Bahasa"
                value="{{ $val }}">
            <label>Nama Bahasa</label>
        </div>
    </div>
    @endforeach
</div>
            <button type="button" class="add-item-btn" onclick="addLanguage()">
                <i class="fas fa-plus"></i> Tambah Bahasa
            </button>
        </div>

        {{-- ===== SERTIFIKASI ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-certificate"></i>Sertifikasi</h4>
<div id="certification-container">
    @foreach($portfolio->data['certification'] ?? [''] as $i => $val)
    <div class="cert-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="form-floating">
            <input type="text" class="form-control" name="certification[]" placeholder="Nama Sertifikasi"
                value="{{ $val }}">
            <label>Nama Sertifikasi</label>
        </div>
    </div>
    @endforeach
</div>
            <button type="button" class="add-item-btn" onclick="addCertification()">
                <i class="fas fa-plus"></i> Tambah Sertifikasi
            </button>
        </div>

        {{-- ===== PROYEK ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-project-diagram"></i>Proyek</h4>
<div id="projects-container">
    @foreach($portfolio->data['project_name'] ?? [''] as $i => $val)
    <div class="project-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="project_name[]" placeholder="Nama Proyek"
                        value="{{ $val }}">
                    <label>Nama Proyek</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="url" class="form-control" name="project_url[]" placeholder="URL Proyek"
                        value="{{ $portfolio->data['project_url'][$i] ?? '' }}">
                    <label>URL Proyek</label>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating">
                    <textarea class="form-control" name="project_description[]" placeholder="Deskripsi" style="height:90px;">{{ $portfolio->data['project_description'][$i] ?? '' }}</textarea>
                    <label>Deskripsi Proyek</label>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
            <button type="button" class="add-item-btn" onclick="addProject()">
                <i class="fas fa-plus"></i> Tambah Proyek
            </button>
        </div>

        {{-- ===== REFERENSI ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-user-friends"></i>Referensi</h4>
<div id="reference-container">
    @foreach($portfolio->data['reference_name'] ?? [''] as $i => $val)
    <div class="reference-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="reference_name[]" placeholder="Nama"
                        value="{{ $val }}">
                    <label>Nama</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="reference_position[]" placeholder="Jabatan"
                        value="{{ $portfolio->data['reference_position'][$i] ?? '' }}">
                    <label>Jabatan</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="reference_company[]" placeholder="Perusahaan"
                        value="{{ $portfolio->data['reference_company'][$i] ?? '' }}">
                    <label>Perusahaan</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="tel" class="form-control" name="reference_phone[]" placeholder="No. HP"
                        value="{{ $portfolio->data['reference_phone'][$i] ?? '' }}">
                    <label>Nomor HP</label>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
            <button type="button" class="add-item-btn" onclick="addReference()">
                <i class="fas fa-plus"></i> Tambah Referensi
            </button>
        </div>

        {{-- SUBMIT --}}
        <div class="actions">
            @auth
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-times me-1"></i> Batal
            </a>
            @else
            <a href="{{ route('home') }}" class="btn btn-secondary">
                <i class="fas fa-times me-1"></i> Batal
            </a>
            @endauth
            <button type="submit" class="btn btn-primary">
                @if(isset($portfolio))
                    Simpan & Lanjut
                    <i class="fas fa-arrow-right ms-2"></i>
                @elseif(isset($selectedTemplateId))
                    Simpan & Lanjut
                    <i class="fas fa-arrow-right ms-2"></i>
                @else
                    Selanjutnya: Pilih Template
                    <i class="fas fa-arrow-right ms-2"></i>
                @endif
            </button>
        </div>

    </form>
</div>

<script>
// Photo preview
document.getElementById('profile_photo').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const preview = document.getElementById('photo-preview');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
});

// Remove item
function removeItem(btn) {
    const item = btn.closest(
        '.education-item,.experience-item,.skill-item,.project-item,.language-item,.cert-item,.reference-item'
    );
    if (item) item.remove();
}

// Clone helpers
function cloneFirst(containerId) {
    const c = document.getElementById(containerId);
    const clone = c.firstElementChild.cloneNode(true);
    clone.querySelectorAll('input,textarea,select').forEach(el => {
        if (el.tagName !== 'SELECT') el.value = '';
        else el.selectedIndex = 0;
    });
    c.appendChild(clone);
}

function addEducation()     { cloneFirst('education-container'); }
function addExperience()    { cloneFirst('experience-container'); }
function addSkill()         { cloneFirst('skills-container'); }
function addProject()       { cloneFirst('projects-container'); }
function addLanguage()      { cloneFirst('language-container'); }
function addCertification() { cloneFirst('certification-container'); }
function addReference()     { cloneFirst('reference-container'); }

// Bootstrap Client-side Validation
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation, #portfolio-form')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
</script>
