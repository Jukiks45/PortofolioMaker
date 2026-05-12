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
    <div class="wizard-step completed">
        <div class="wizard-circle"><i class="fas fa-check" style="font-size:.7rem;"></i></div>
        <p>Preview</p>
    </div>
    <div class="wizard-step active">
        <div class="wizard-circle">4</div>
        <p>Bagikan</p>
    </div>
</div>

{{-- MAIN CONTAINER --}}
<div class="download-container">

    {{-- HEADER --}}
    <div class="download-header">
        <h2><i class="fas fa-share-alt me-2"></i>Bagikan Portfolio</h2>
        <p>Pilih cara bagaimana Anda ingin membagikan portfolio Anda</p>
    </div>

    {{-- TEMPLATE INFO BADGE --}}
    <div class="template-info">
        <div>
            <span class="template-name" id="template-display-name">Template Name</span>
            <span class="template-style" id="template-display-style">Template Style</span>
        </div>
        <div>
            <span class="status-badge status-success">
                <i class="fas fa-check-circle"></i> Siap untuk didownload
            </span>
        </div>
    </div>

    {{-- RINGKASAN PORTFOLIO --}}
    <div class="portfolio-summary">
        <h5><i class="fas fa-file-alt"></i>Ringkasan Portfolio</h5>
        <div class="summary-item">
            <span class="summary-label">Nama</span>
            <span class="summary-value" id="summary-name">–</span>
        </div>
        <div class="summary-item">
            <span class="summary-label">Pekerjaan</span>
            <span class="summary-value" id="summary-job">–</span>
        </div>
        <div class="summary-item">
            <span class="summary-label">Template</span>
            <span class="summary-value" id="summary-template">–</span>
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Item</span>
            <span class="summary-value" id="summary-items">–</span>
        </div>
    </div>

    {{-- PILIHAN FORMAT DOWNLOAD --}}
    <div class="download-options">
        <div class="option-card selected">
            <span class="option-icon"><i class="fas fa-file-pdf"></i></span>
            <div class="option-title">PDF Professional</div>
            <div class="option-description">
                Format PDF berkualitas tinggi yang siap dicetak dan dibagikan.
                Cocok untuk aplikasi kerja formal.
            </div>
            <span class="option-size"><i class="fas fa-file me-1"></i>~200 KB</span>
        </div>

        <div class="option-card">
            <span class="option-icon"><i class="fas fa-globe"></i></span>
            <div class="option-title">🌐 Website Portfolio</div>
            <div class="option-description">
                Portfolio Anda akan ditampilkan sebagai website yang bisa langsung dibuka dan dibagikan.
            </div>
            <span class="option-size"><i class="fas fa-folder me-1"></i>~500 KB</span>
        </div>
    </div>

    {{-- ACTIONS BAR --}}
    <div class="actions">
        @auth
        <a href="{{ route('portfolio.preview', $portfolio->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        @else
        <a href="{{ route('guest.portfolio.preview', $portfolio->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        @endauth
        <a id="downloadBtn" href="{{ route('portfolio.render', $portfolio->id) }}" target="_blank" class="btn btn-primary">
            <i class="fas fa-file-pdf me-1"></i> Download CV (PDF)
        </a>
    </div>

    {{-- AKSI TAMBAHAN --}}
    <div class="additional-actions">
        <button type="button" class="btn btn-warning" onclick="sharePortfolio()">
            <i class="fas fa-share-alt me-1"></i> Bagikan
        </button>
        @auth
        <button type="button" class="btn btn-danger" onclick="deletePortfolio()">
            <i class="fas fa-trash me-1"></i> Hapus Portfolio
        </button>
        @endauth
    </div>

</div>{{-- /.download-container --}}

<script>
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
        // Ambil data dari PHP (database)
        const portfolioData = @json($data);

        // Ambil template dari URL atau session
        const urlParams = new URLSearchParams(window.location.search);
        const template = urlParams.get('template') || sessionStorage.getItem('selectedTemplate') || 'modern';

        applyTemplate(template);
        populateSummary(portfolioData, template);
    }

    function applyTemplate(templateName) {
        const tpl = templates[templateName] || templates['modern'];
        document.getElementById('template-display-name').textContent = tpl.name;
        document.getElementById('template-display-style').textContent = tpl.style;
    }

    function populateSummary(data, template) {
        const tpl = templates[template] || templates['modern'];
        document.getElementById('summary-name').textContent = data.name || '–';
        document.getElementById('summary-job').textContent = data.job_title || '–';
        document.getElementById('summary-template').textContent = tpl.name;

        // Count items from database
        let count = 0;
        if (data.education && Array.isArray(data.education)) count += data.education.length;
        if (data.experience && Array.isArray(data.experience)) count += data.experience.length;
        if (data.skills && Array.isArray(data.skills)) count += data.skills.length;
        if (data.projects && Array.isArray(data.projects)) count += data.projects.length;
        if (data.language && Array.isArray(data.language)) count += data.language.length;
        if (data.certification && Array.isArray(data.certification)) count += data.certification.length;
        if (data.reference && Array.isArray(data.reference)) count += data.reference.length;

        document.getElementById('summary-items').textContent = count + ' item';
    }

    // Dapatkan URL yang sedang aktif berdasarkan pilihan option card
    function getActiveShareUrl() {
        const selectedCard = document.querySelector('.option-card.selected');
        const cards = document.querySelectorAll('.option-card');
        const selectedIndex = Array.from(cards).indexOf(selectedCard);

        if (selectedIndex === 1) {
            // Website Portfolio terpilih
            return "{{ route('portfolio.website', $portfolio->slug) }}";
        } else {
            // PDF / CV terpilih (default)
            return "{{ route('portfolio.render', $portfolio->id) }}";
        }
    }

    function sharePortfolio() {
        const shareUrl = getActiveShareUrl();
        const cards = document.querySelectorAll('.option-card');
        const selectedIndex = Array.from(cards).indexOf(document.querySelector('.option-card.selected'));
        const shareType = selectedIndex === 1 ? 'Website Portfolio' : 'CV / PDF';

        Swal.fire({
            title: 'Bagikan Portfolio',
            text: shareType + ': ' + shareUrl,
            icon: 'info',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#4f46e5',
            denyButtonColor: '#6c757d',
            cancelButtonColor: '#adb5bd',
            confirmButtonText: 'Salin Link',
            denyButtonText: 'Buka Link',
            cancelButtonText: 'Tutup'
        }).then((result) => {
            if (result.isConfirmed) {
                copyToClipboard(shareUrl);
            } else if (result.isDenied) {
                window.open(shareUrl, '_blank');
            }
        });
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Link berhasil disalin ke clipboard!');
        }).catch(() => {
            const tmp = document.createElement('input');
            tmp.value = text;
            document.body.appendChild(tmp);
            tmp.select();
            document.execCommand('copy');
            document.body.removeChild(tmp);
            showToast('Link berhasil disalin ke clipboard!');
        });
    }

    @auth
    function deletePortfolio() {
        Swal.fire({
            title: 'Yakin?',
            text: 'Portfolio akan dihapus permanen',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route('portfolio.destroy', $portfolio->id) }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Portfolio berhasil dihapus',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '{{ route('portfolio.index') }}';
                        });
                    } else {
                        Swal.fire('Gagal', data.message || 'Terjadi kesalahan.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Gagal menghapus data', 'error');
                });
            }
        });
    }
    @endauth

    document.addEventListener('DOMContentLoaded', loadPortfolioData);

    // Dynamic Download Button based on selected option
    const optionCards = document.querySelectorAll('.option-card');
    const downloadBtn = document.getElementById('downloadBtn');

    optionCards.forEach((card, index) => {
        card.addEventListener('click', () => {

            // Reset all cards
            optionCards.forEach(c => c.classList.remove('selected'));

            // Activate clicked card
            card.classList.add('selected');

            // Update button based on selection
            if (index === 0) {
                // PDF Option
                downloadBtn.href = "{{ route('portfolio.render', $portfolio->id) }}";
                downloadBtn.innerHTML = '<i class="fas fa-file-pdf me-1"></i> Download CV (PDF)';
                downloadBtn.className = "btn btn-primary";
            } else {
                // Website Option
                downloadBtn.href = "{{ route('portfolio.website', $portfolio->slug) }}";
                downloadBtn.innerHTML = '<i class="fas fa-globe me-1"></i> Lihat Website';
                downloadBtn.className = "btn btn-success";
            }
        });
    });
</script>
