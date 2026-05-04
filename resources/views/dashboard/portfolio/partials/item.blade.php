<div class="portfolio-item">

    <div style="display:flex;align-items:center;gap:.875rem;flex:1;min-width:0;">
        <div class="user-avatar" style="flex-shrink:0;border-radius:10px;">
            {{ strtoupper(substr($portfolio->title ?? 'P', 0, 1)) }}
        </div>
        <div style="min-width:0;">
            <h6 class="mb-1" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                {{ $portfolio->title ?? '-' }}
            </h6>
            <small class="text-muted" style="font-size:.78rem;">
                <i class="fas fa-palette me-1" style="color:#c4b5fd;"></i>
                {{ optional($portfolio->template)->title ?? '-' }}
                &nbsp;·&nbsp;
                <i class="fas fa-clock me-1" style="color:#c4b5fd;"></i>
                {{ $portfolio->updated_at?->diffForHumans() ?? '-' }}
            </small>
            <div class="mt-1">
                <small class="text-muted">link website: </small>
                <a href="{{ route('portfolio.website', $portfolio->slug) }}" target="_blank" class="small text-primary text-decoration-none" style="font-size:.75rem;">
                    {{ route('portfolio.website', $portfolio->slug) }}
                </a>
            </div>
        </div>
    </div>

    <div class="portfolio-actions">
        <a href="{{ route('portfolio.preview', $portfolio->id) }}"
            class="btn btn-sm btn-outline-secondary"
            title="Preview" data-bs-toggle="tooltip">
            <i class="fas fa-eye"></i>
        </a>
        <button class="btn btn-sm btn-outline-primary btn-modal"
            data-url="/portfolio/{{ $portfolio->id }}/edit-partial" 
            data-title="Edit Portfolio"
            title="Edit" data-bs-toggle="tooltip">
            <i class="fas fa-edit"></i>
        </button>
        <a href="{{ route('portfolio.download.page', $portfolio->id) }}"
            class="btn btn-sm btn-success"
            title="Download" data-bs-toggle="tooltip">
            <i class="fas fa-download"></i>
        </a>
    </div>

</div>
