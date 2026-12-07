{{-- WIZARD STEPS --}}
<div class="wizard-steps">
    <div class="wizard-step completed">
        <div class="wizard-circle"><i class="fas fa-check" style="font-size:.7rem;"></i></div>
        <p>Isi Data</p>
    </div>
    <div class="wizard-step completed">
        <div class="wizard-circle"><i class="fas fa-check" style="font-size:.7rem;"></i></div>
        <p>Pilih Template</p>
    </div>
    <div class="wizard-step active">
        <div class="wizard-circle">3</div>
        <p>Preview</p>
    </div>
    <div class="wizard-step">
        <div class="wizard-circle">4</div>
        <p>Download</p>
    </div>
</div>

{{-- MAIN CONTAINER --}}
<div class="preview-container">

    {{-- HEADER — konsisten dengan .form-header & template header --}}
    <div class="preview-header">
        <h2><i class="fas fa-eye me-2"></i>Preview Portfolio</h2>
        <p>Ini adalah tampilan akhir portfolio Anda sebelum didownload</p>
    </div>

    {{-- TEMPLATE INFO BADGE --}}
    <div class="template-info">
        <div>
            <span class="template-name" id="template-display-name">Template Name</span>
            <span class="template-style" id="template-display-style">Template Style</span>
        </div>
        <div>
            <i class="fas fa-desktop me-2" style="color:#94a3b8;"></i>
            <span style="font-size:.85rem;color:#94a3b8;font-weight:500;">Mode Preview</span>
        </div>
    </div>

    {{-- PORTFOLIO PREVIEW CARD --}}
    <div class="portfolio-preview">

        {{-- Portfolio Header --}}
        <div class="portfolio-header">
            <div class="portfolio-photo">
                <img id="preview-photo" 
                    src="{{ (auth()->check() && auth()->user()->avatar) 
                        ? (str_starts_with(auth()->user()->avatar, 'uploads/') ? asset(auth()->user()->avatar) : asset('storage/' . auth()->user()->avatar)) 
                        : asset('images/default-avatar.png') }}" 
                    alt="Profile Photo">
            </div>
            <div class="portfolio-info">
                <h1 id="preview-name">John Doe</h1>
                <h3 id="preview-job-title">Frontend Developer</h3>
                <p id="preview-about">
                    Developer berpengalaman dalam pembuatan aplikasi web modern
                    dengan fokus pada user experience dan performa.
                </p>
            </div>
            <div class="portfolio-contact">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span id="preview-email">john.doe@example.com</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span id="preview-phone">+62 812-3456-7890</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="preview-location">Jakarta, Indonesia</span>
                </div>
                <div class="contact-item" id="website-row">
                    <i class="fas fa-globe"></i>
                    <span id="preview-website"></span>
                </div>
            </div>
        </div>

        {{-- Pendidikan --}}
        <div class="section">
            <h4 class="section-title">
                <i class="fas fa-graduation-cap"></i>
                Pendidikan
            </h4>
            <div id="preview-education"></div>
        </div>

        {{-- Pengalaman Kerja --}}
        <div class="section">
            <h4 class="section-title">
                <i class="fas fa-briefcase"></i>
                Pengalaman Kerja
            </h4>
            <div id="preview-experience"></div>
        </div>

        {{-- Keterampilan --}}
        <div class="section">
            <h4 class="section-title">
                <i class="fas fa-star"></i>
                Keterampilan
            </h4>
            <div id="preview-skills"></div>
        </div>

        {{-- Proyek --}}
        <div class="section">
            <h4 class="section-title">
                <i class="fas fa-project-diagram"></i>
                Proyek
            </h4>
            <div id="preview-projects"></div>
        </div>

        {{-- Bahasa --}}
        <div class="section">
            <h4 class="section-title">
                <i class="fas fa-language"></i>
                Bahasa
            </h4>
            <div id="preview-languages"></div>
        </div>

        {{-- Sertifikasi --}}
        <div class="section">
            <h4 class="section-title">
                <i class="fas fa-certificate"></i>
                Sertifikasi
            </h4>
            <ul id="preview-certifications"></ul>
        </div>

        {{-- Referensi --}}
        <div class="section">
            <h4 class="section-title">
                <i class="fas fa-user-friends"></i>
                Referensi
            </h4>
            <div id="preview-references"></div>
        </div>

    </div>{{-- /.portfolio-preview --}}

    {{-- ACTIONS — konsisten dengan semua tahap lain --}}
    <div class="actions">
        {{-- BACK & EDIT BUTTONS --}}

        <a href="{{ auth()->check() ? route('portfolio.template', $portfolio->id) : route('guest.portfolio.template', $portfolio->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ auth()->check() ? route('portfolio.edit', $portfolio->id) : route('guest.portfolio.edit', $portfolio->id) }}" class="btn btn-secondary">
            <i class="fas fa-edit me-1"></i> Edit Data
        </a>

        {{-- PAYMENT / DOWNLOAD BUTTON --}}
        @if (!$portfolio->is_paid)
            <button class="btn btn-success" onclick="payNow()">
                💳 Bayar & Unlock Download
            </button>
            <p class="text-danger small mt-2 mb-0">
                🔒 Download terkunci — silakan lakukan pembayaran terlebih dahulu
            </p>
        @else
            <a href="{{ auth()->check()
                ? route('portfolio.download.page', $portfolio->id)
                : route('guest.portfolio.download', $portfolio->id) }}"
                class="btn btn-primary">
                ⬇️ Download Sekarang
            </a>
        @endif
    </div>

</div>{{-- /.preview-container --}}

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script>
    // Template configuration
    const templates = {
        'modern': {
            name: 'Modern Resume',
            style: 'Minimalist'
        },
        'creative': {
            name: 'Creative Resume',
            style: 'Artistic'
        },
        'professional': {
            name: 'Professional CV',
            style: 'Corporate'
        }
    };

    function loadPortfolioData() {
        const urlParams = new URLSearchParams(window.location.search);
        const template = urlParams.get('template') || sessionStorage.getItem('selectedTemplate') || 'modern';

        applyTemplate(template);

        const formData = @json($data);
        const storageBase = "{{ asset('storage') }}";
        populatePreview(formData, storageBase);
    }

    function applyTemplate(templateName) {
        const tpl = templates[templateName] || templates['modern'];
        document.getElementById('template-display-name').textContent = tpl.name;
        document.getElementById('template-display-style').textContent = tpl.style;
    }


    function populatePreview(data, storageBase) {
        // Profile Photo
        if (data.profile_photo) {
            let photoUrl = data.profile_photo;
            
            // Jika sudah URL lengkap (dari asset() di PHP), gunakan langsung
            if (photoUrl.startsWith('http')) {
                document.getElementById('preview-photo').src = photoUrl;
            } else {
                if (photoUrl.startsWith('profiles/')) {
                    photoUrl = storageBase + '/' + photoUrl;
                } else if (!photoUrl.startsWith('http') && !photoUrl.startsWith('/')) {
                    // Berarti path relatif seperti 'uploads/avatars/...'
                    photoUrl = window.location.origin + '/' + photoUrl;
                }
                document.getElementById('preview-photo').src = photoUrl;
            }
        }

        // Basic info
        document.getElementById('preview-name').textContent = data.name || '-';
        document.getElementById('preview-job-title').textContent = data.job_title || '-';
        document.getElementById('preview-about').textContent = data.about || '';
        document.getElementById('preview-email').textContent = data.email || '-';
        document.getElementById('preview-phone').textContent = data.phone || '-';
        document.getElementById('preview-location').textContent = data.location || '-';
        document.getElementById('preview-website').textContent = data.website || '';

        // Hide website row if empty
        if (!data.website) {
            document.getElementById('website-row').style.display = 'none';
        }

        // Education
        const eduContainer = document.getElementById('preview-education');
        eduContainer.innerHTML = (data.education || []).map(edu => `
        <div class="education-item">
            <div class="item-header">
                <div>
                    <div class="item-title">${edu.institution}</div>
                    <div class="item-subtitle">${edu.degree}${edu.field ? ' — ' + edu.field : ''}</div>
                </div>
                <div class="item-date">${edu.start_year} – ${edu.end_year || 'Sekarang'}</div>
            </div>
        </div>
    `).join('') || '<p style="color:#94a3b8;font-size:.875rem;">Belum ada data pendidikan.</p>';

        // Experience
        const expContainer = document.getElementById('preview-experience');
        expContainer.innerHTML = (data.experience || []).map(exp => `
        <div class="experience-item">
            <div class="item-header">
                <div>
                    <div class="item-title">${exp.company}</div>
                    <div class="item-subtitle">${exp.position}</div>
                    ${exp.location ? `<div class="item-location"><i class="fas fa-map-marker-alt" style="font-size:.7rem;"></i> ${exp.location}</div>` : ''}
                </div>
                <div class="item-date">${exp.start_date} – ${exp.end_date || 'Sekarang'}</div>
            </div>
            ${exp.description ? `<div class="item-description">${exp.description}</div>` : ''}
        </div>
    `).join('') || '<p style="color:#94a3b8;font-size:.875rem;">Belum ada pengalaman kerja.</p>';

        // Skills
        const skillContainer = document.getElementById('preview-skills');
        if (data.skills && data.skills.length) {
            skillContainer.innerHTML = `
            <div class="skills-grid">
                <div class="skill-category">
                    <h6>Daftar Keterampilan</h6>
                    <ul class="skill-list">
                        ${data.skills.map(s => `
                            <li><i class="fas fa-check-circle"></i>${s.name}<span style="margin-left:auto;font-size:.75rem;opacity:.7;">${s.level}</span></li>
                        `).join('')}
                    </ul>
                </div>
            </div>
        `;
        } else {
            skillContainer.innerHTML = '<p style="color:#94a3b8;font-size:.875rem;">Belum ada keterampilan.</p>';
        }

        // Projects
        const projContainer = document.getElementById('preview-projects');
        if (data.projects && data.projects.length) {
            projContainer.innerHTML = `
            <div class="project-grid">
                ${data.projects.map(p => `
                    <div class="project-card">
                        <div class="project-title">${p.name}</div>
                        ${p.description ? `<div class="item-description">${p.description}</div>` : ''}
                        ${p.url ? `<a href="${p.url}" class="project-url" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Proyek</a>` : ''}
                    </div>
                `).join('')}
            </div>
        `;
        } else {
            projContainer.innerHTML = '<p style="color:#94a3b8;font-size:.875rem;">Belum ada proyek.</p>';
        }

        // Languages
        const langContainer = document.getElementById('preview-languages');
        langContainer.innerHTML = (data.language || []).map(l =>
            `<span class="language-item">${l}</span>`
        ).join('') || '<p style="color:#94a3b8;font-size:.875rem;">Belum ada data bahasa.</p>';

        // Certifications
        const certContainer = document.getElementById('preview-certifications');
        certContainer.innerHTML = (data.certification || []).map(c =>
            `<li>${c}</li>`
        ).join('') || '<li style="color:#94a3b8;font-size:.875rem;list-style:none;">Belum ada sertifikasi.</li>';

        // References
        const refContainer = document.getElementById('preview-references');
        refContainer.innerHTML = (data.reference || []).map(r => `
        <div class="reference-item">
            <div class="item-title">${r.name}</div>
            <div class="item-subtitle">${r.position}${r.company ? ' — ' + r.company : ''}</div>
            ${r.phone ? `<div class="item-location"><i class="fas fa-phone" style="font-size:.7rem;"></i> ${r.phone}</div>` : ''}
        </div>
    `).join('') || '<p style="color:#94a3b8;font-size:.875rem;">Belum ada referensi.</p>';
    }

    document.addEventListener('DOMContentLoaded', loadPortfolioData);

    function payNow() {
        fetch('/portfolio/{{ $portfolio->id }}/snap-token')
            .then(response => response.json())
            .then(data => {
                if (!data.token) {
                    showToast(data.message || 'Gagal memulai pembayaran.', 'error');
                    return;
                }

                snap.pay(data.token, {
                    onSuccess: function(result) {
                        // Verifikasi status ke server (server cek ulang ke Midtrans)
                        fetch('/portfolio/{{ $portfolio->id }}/verify-payment', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    order_id: result.order_id || data.order_id
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    showToast("Pembayaran berhasil! Download sudah terbuka.");
                                    setTimeout(() => {
                                        window.location.reload();
                                    }, 1500);
                                } else {
                                    showToast("Terjadi kesalahan: " + (data.message ||
                                        "Gagal memperbarui status pembayaran"), "error");
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                showToast(
                                    "Gagal memperbarui status pembayaran. Halaman akan dimuat ulang.",
                                    "error");
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1500);
                            });
                    },
                    onPending: function(result) {
                        showToast("Menunggu pembayaran...", "warning");
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    },
                    onError: function(result) {
                        showToast("Pembayaran gagal. Silakan coba lagi.", "error");
                    },
                    onClose: function() {
                        // User menutup popup pembayaran tanpa menyelesaikan
                        showToast("Pembayaran dibatalkan. Silakan coba lagi saat Anda siap.",
                        "warning");
                    }
                });
            })
            .catch(err => {
                console.error(err);
                showToast("Gagal mengambil token pembayaran", "error");
            });
    }
</script>
