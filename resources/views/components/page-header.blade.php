@props(['title'])

<div class="page-header-inline">
    <nav class="topbar-breadcrumb page-header-breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('dashboard') }}">Home</a>
        <span class="topbar-breadcrumb-sep">/</span>
        <span class="topbar-breadcrumb-current">{{ $title }}</span>
    </nav>
    <h1 class="page-title">{{ $title }}</h1>
</div>
