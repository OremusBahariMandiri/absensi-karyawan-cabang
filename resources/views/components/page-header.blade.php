@props(['title'])

<div class="page-header-inline">
    <nav class="topbar-breadcrumb page-header-breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('dashboard') }}">Home</a>
        <span class="topbar-breadcrumb-sep">/</span>
        <span class="topbar-breadcrumb-current">{{ $title }}</span>
    </nav>
    <div class="page-header-title-row">
        <h1 class="page-title fs-2">{{ $title }}</h1>
        @isset($actions)
            <div class="page-header-actions">{{ $actions }}</div>
        @endisset
    </div>
</div>
