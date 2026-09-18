@props(['title', 'icon' => null])

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h1 class="h4 mb-0 d-flex align-items-center gap-2">
        @if($icon)
            <i class="bi {{ $icon }} text-primary"></i>
        @endif
        {{ $title }}
    </h1>

    @isset($actions)
        <div class="d-flex gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
