<div class="template-container">

    {{-- WIZARD --}}
    <div class="wizard-steps">
        <div class="wizard-step completed">
            <div class="wizard-circle"><i class="fas fa-check" style="font-size:.7rem;"></i></div>
            <p>Isi Data</p>
        </div>
        <div class="wizard-step active">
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

    {{-- HEADER --}}
    <div class="form-header">
        <h2><i class="fas fa-palette me-2"></i>Pilih Template Portfolio</h2>
        <p>Pilih template CV untuk PDF dan template Website untuk tampilan publik Anda</p>
    </div>

    {{-- TABS --}}
    <ul class="nav nav-pills mb-4 justify-content-center custom-tabs" id="templateTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="cv-tab" data-bs-toggle="pill" data-bs-target="#cv-templates" type="button" role="tab">
                <i class="fas fa-file-pdf me-2"></i>Template CV (PDF)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="website-tab" data-bs-toggle="pill" data-bs-target="#website-templates" type="button" role="tab">
                <i class="fas fa-globe me-2"></i>Template Website
            </button>
        </li>
    </ul>

    <div class="tab-content" id="templateTabContent">
        {{-- CV TEMPLATES --}}
        <div class="tab-pane fade show active" id="cv-templates" role="tabpanel">
            <div class="template-grid">
                {{-- Anggap semua di DB saat ini adalah CV --}}
                @foreach($templates as $template)
                    @php
                        $previewFile = $template->image_path ? public_path('storage/' . $template->image_path) : null;
                        $hasPreview = $previewFile && file_exists($previewFile);
                    @endphp
                    <div class="template-card {{ ($portfolio->template_id == $template->id || session('selected_template_id') == $template->id) ? 'selected' : '' }}" 
                        data-type="cv" data-id="{{ $template->id }}" onclick="selectTemplate('{{ $template->id }}', 'cv', this)">
                        <div class="template-preview {{ $hasPreview ? '' : 'has-fallback' }}">
                            @if($hasPreview)
                                <img src="{{ asset('storage/' . $template->image_path) }}" alt="{{ $template->title }}">
                            @else
                                <div class="preview-fallback">
                                    <span class="pf-initial">{{ strtoupper(substr($template->title, 0, 1)) }}</span>
                                    <span class="pf-title">{{ $template->title }}</span>
                                    @if($template->category_name)
                                        <span class="pf-cat">{{ $template->category_name }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="template-info">
                            <div class="template-name">{{ $template->title }}</div>
                            <div class="template-style">{{ $template->category_name }}</div>
                        </div>
                    </div>
                @endforeach
                @if($templates->isEmpty())
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada template CV tersedia.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- WEBSITE TEMPLATES --}}
        <div class="tab-pane fade" id="website-templates" role="tabpanel">
            <div class="template-grid">
                @foreach($websiteTemplates as $wTpl)
                    @php
                        $previewFile = $wTpl->image_path ? public_path('storage/' . $wTpl->image_path) : null;
                        $hasPreview = $previewFile && file_exists($previewFile);
                    @endphp
                    <div class="template-card {{ $portfolio->website_template == $wTpl->id ? 'selected' : '' }}" 
                        data-type="website" data-id="{{ $wTpl->id }}" onclick="selectTemplate('{{ $wTpl->id }}', 'website', this)">
                        <div class="template-preview {{ $hasPreview ? '' : 'has-fallback' }}">
                            @if($hasPreview)
                                <img src="{{ asset('storage/' . $wTpl->image_path) }}" alt="{{ $wTpl->title }}">
                            @else
                                <div class="preview-fallback">
                                    <span class="pf-initial">{{ strtoupper(substr($wTpl->title, 0, 1)) }}</span>
                                    <span class="pf-title">{{ $wTpl->title }}</span>
                                    <span class="pf-cat">{{ $wTpl->category_name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="template-info">
                            <div class="template-name">{{ $wTpl->title }}</div>
                            <div class="template-style">{{ $wTpl->category_name }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ACTIONS --}}
    <div class="actions">
        @auth
        <a href="{{ route('portfolio.edit', $portfolio->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        @else
        <a href="{{ route('guest.portfolio.edit', $portfolio->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        @endauth
        <button type="button" class="btn btn-primary" id="preview-btn" onclick="goToPreview()" disabled>
            <i class="fas fa-eye me-2"></i>Lihat Preview
        </button>
    </div>

</div>

<script>
const routes = {
    preview: "{{ auth()->check()
        ? route('portfolio.preview', $portfolio->id)
        : route('guest.portfolio.preview', $portfolio->id) }}"
};

let selectedCV = "{{ session('selected_template_id') ?? '' }}";
let selectedWebsite = "{{ $portfolio->website_template ?? '' }}";

function selectTemplate(templateId, type, element) {
    // Hilangkan seleksi hanya di dalam tab yang sama (berdasarkan tipe)
    const container = element.closest('.tab-pane');
    container.querySelectorAll('.template-card').forEach(c => c.classList.remove('selected'));
    
    element.classList.add('selected');
    
    if (type === 'cv') {
        selectedCV = templateId;
        sessionStorage.setItem('selectedTemplate', templateId);
    } else {
        selectedWebsite = templateId;
        sessionStorage.setItem('selectedWebsite', templateId);
    }
    
    // Aktifkan tombol preview jika minimal salah satu dipilih
    document.getElementById('preview-btn').disabled = !(selectedCV || selectedWebsite);

    // Toast feedback
    const name = element.querySelector('.template-name').textContent;
    showToast(`Template ${type.toUpperCase()} "${name}" dipilih!`);
}

function goToPreview() {
    if (selectedCV || selectedWebsite) {
        let url = routes.preview + '?';
        if (selectedCV) url += 'template_id=' + selectedCV + '&';
        if (selectedWebsite) url += 'website_template_id=' + selectedWebsite;
        
        window.location.href = url;
    } else {
        showToast('Silakan pilih template terlebih dahulu!', 'warning');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Restore selection from sessionStorage if exists
    const savedCV = sessionStorage.getItem('selectedTemplate') || selectedCV;
    const savedWeb = sessionStorage.getItem('selectedWebsite') || selectedWebsite;
    
    if (savedCV) {
        const card = document.querySelector(`.template-card[data-type="cv"][data-id="${savedCV}"]`);
        if (card) {
            card.classList.add('selected');
            selectedCV = savedCV;
        }
    }
    
    if (savedWeb) {
        const card = document.querySelector(`.template-card[data-type="website"][data-id="${savedWeb}"]`);
        if (card) {
            card.classList.add('selected');
            selectedWebsite = savedWeb;
        }
    }
    
    document.getElementById('preview-btn').disabled = !(selectedCV || selectedWebsite);
});
</script>
