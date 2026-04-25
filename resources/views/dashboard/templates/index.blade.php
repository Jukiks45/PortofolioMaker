@extends('layouts.dashboard')

@section('title', 'Templates')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Portfolio Templates</h2>
                <p class="text-muted mb-0">
                    Choose a template for your portfolio.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @foreach($templates as $template)
            <div class="col-lg-4 col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <img src="{{ $template->image_path ? asset('storage/' . $template->image_path) : 'https://placehold.co/600x400?text=No+Thumbnail' }}" 
                        class="card-img-top" alt="{{ $template->title }}" 
                        style="height: 450px; object-fit: cover; object-position: top; cursor: pointer;"
                        onclick="showPreview('{{ $template->title }}', '{{ $template->image_path ? asset('storage/' . $template->image_path) : '' }}')">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">{{ $template->title }}</h5>
                        <p class="text-muted small">{{ $template->category_name ?? 'General Template' }}</p>
                        <div class="template-actions">
                            <button type="button" class="btn-template btn-preview" 
                                onclick="showPreview('{{ $template->title }}', '{{ $template->image_path ? asset('storage/' . $template->image_path) : '' }}')">
                                <i class="fas fa-eye"></i> Preview
                            </button>
                            <a href="{{ route('portfolio.create', ['template_id' => $template->id]) }}" class="btn-template btn-primary">
                                <i class="fas fa-plus"></i> Use Template
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewTemplateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalTemplateTitle">Template Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <img id="modalTemplateImage" src="" class="img-fluid rounded shadow-sm" style="max-height: 80vh;" alt="Preview">
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function showPreview(title, imageUrl) {
        if (!imageUrl) return;
        document.getElementById('modalTemplateTitle').innerText = title;
        document.getElementById('modalTemplateImage').src = imageUrl;
        new bootstrap.Modal(document.getElementById('previewTemplateModal')).show();
    }
</script>
@endpush
