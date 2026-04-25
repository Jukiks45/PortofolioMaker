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

    <form id="portfolio-form"
        action="{{ isset($portfolio) ? route('portfolio.update', $portfolio->id) : route('portfolio.store') }}"
        method="POST"
        enctype="multipart/form-data">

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
                    Foto Profil
                </label>
                <input type="file" class="form-control" id="profile_photo" name="profile_photo" accept="image/*">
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
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="Nama Lengkap" required
                            value="{{ $portfolio->data['name'] ?? (auth()->user()->name ?? '') }}">
                        <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="job_title" name="job_title"
                            placeholder="Jabatan" required
                            value="{{ $portfolio->data['job_title'] ?? (auth()->user()->job_title ?? '') }}">
                        <label for="job_title">Jabatan / Pekerjaan <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="Email" required
                            value="{{ $portfolio->data['email'] ?? (auth()->user()->email ?? '') }}">
                        <label for="email">Email <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="tel" class="form-control" id="phone" name="phone"
                            placeholder="Nomor HP"
                            value="{{ $portfolio->data['phone'] ?? (auth()->user()->phone ?? '') }}">
                        <label for="phone">Nomor HP</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="location" name="location"
                            placeholder="Lokasi"
                            value="{{ $portfolio->data['location'] ?? (auth()->user()->location ?? '') }}">
                        <label for="location">Lokasi</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="url" class="form-control" id="website" name="website"
                            placeholder="Website"
                            value="{{ $portfolio->data['website'] ?? (auth()->user()->website ?? '') }}">
                        <label for="website">Website / Portfolio URL</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" id="about" name="about"
                            placeholder="Tentang Saya" style="height:110px;">{{ $portfolio->data['about'] ?? (auth()->user()->bio ?? '') }}</textarea>
                        <label for="about">Tentang Saya</label>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== PENDIDIKAN ===== --}}
        <div class="form-section">
            <h4><i class="fas fa-graduation-cap"></i>Pendidikan</h4>
<div id="education-container">
    @foreach($portfolio->data['education_institution'] ?? [''] as $i => $val)
    <div class="education-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="education_institution[]" placeholder="Institusi"
                        value="{{ $portfolio->data['education_institution'][$i] ?? '' }}">
                    <label>Institusi / Universitas</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="education_degree[]" placeholder="Gelar"
                        value="{{ $portfolio->data['education_degree'][$i] ?? '' }}">
                    <label>Gelar</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" class="form-control" name="education_field[]" placeholder="Jurusan"
                        value="{{ $portfolio->data['education_field'][$i] ?? '' }}">
                    <label>Jurusan</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="number" class="form-control" name="education_start_year[]" placeholder="Tahun Mulai"
                        value="{{ $portfolio->data['education_start_year'][$i] ?? '' }}">
                    <label>Tahun Mulai</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="number" class="form-control" name="education_end_year[]" placeholder="Tahun Selesai"
                        value="{{ $portfolio->data['education_end_year'][$i] ?? '' }}">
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
    @foreach($portfolio->data['experience_company'] ?? [''] as $i => $val)
    <div class="experience-item">
        <button type="button" class="remove-item" onclick="removeItem(this)">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="experience_company[]" placeholder="Perusahaan"
                        value="{{ $val }}">
                    <label>Perusahaan</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="experience_position[]" placeholder="Jabatan"
                        value="{{ $portfolio->data['experience_position'][$i] ?? '' }}">
                    <label>Jabatan</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" class="form-control" name="experience_location[]" placeholder="Lokasi"
                        value="{{ $portfolio->data['experience_location'][$i] ?? '' }}">
                    <label>Lokasi</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="month" class="form-control" name="experience_start_date[]" placeholder="Mulai"
                        value="{{ $portfolio->data['experience_start_date'][$i] ?? '' }}">
                    <label>Tanggal Mulai</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="month" class="form-control" name="experience_end_date[]" placeholder="Selesai"
                        value="{{ $portfolio->data['experience_end_date'][$i] ?? '' }}">
                    <label>Tanggal Selesai</label>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating">
                    <textarea class="form-control" name="experience_description[]" placeholder="Deskripsi" style="height:90px;">{{ $portfolio->data['experience_description'][$i] ?? '' }}</textarea>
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
                @foreach($portfolio->data['skill_name'] ?? [''] as $i => $skill)
                <div class="skill-item">
                    <button type="button" class="remove-item" onclick="removeItem(this)">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="skill_name[]" placeholder="Nama"
                                    value="{{ $skill }}">
                                <label>Nama Keterampilan</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select class="form-select" name="skill_level[]">
                                    <option value="Pemula" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                    <option value="Menengah" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                    <option value="Mahir" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Mahir' ? 'selected' : '' }}>Mahir</option>
                                    <option value="Ahli" {{ ($portfolio->data['skill_level'][$i] ?? '') == 'Ahli' ? 'selected' : '' }}>Ahli</option>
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
                    Update & Lihat Preview
                    <i class="fas fa-eye ms-2"></i>
                @elseif(isset($selectedTemplateId))
                    Simpan & Lihat Preview
                    <i class="fas fa-eye ms-2"></i>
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
</script>
