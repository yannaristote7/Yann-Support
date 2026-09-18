<div class="col-md-4">
    <a href="{{ $link ?? '#' }}" class="text-decoration-none text-dark">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center stat-card">

            <!-- Icône -->
            <div class="stat-icon me-3 d-flex align-items-center justify-content-center">
                <i class="bi {{ $icon }} fs-2 text-primary"></i>
            </div>

            <!-- Texte -->
            <div>
                <h6 class="mb-1">{{ $title }}</h6>
                <h3 class="fw-bold mb-0">{{ $value }}</h3>
            </div>

        </div>
    </a>
</div>
