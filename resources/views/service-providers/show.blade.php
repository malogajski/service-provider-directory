@extends('layouts.app', ['title' => $serviceProvider->name . ' - Provider'])

@section('content')
    <a href="{{ route('service-providers.index') }}" style="display:inline-block;margin-bottom:12px;color:#0a58ca;text-decoration:none;">
        ← Back to list
    </a>

    <article class="card">
        <div style="width:100%;aspect-ratio:16/9;background:#f3f3f3;border:1px solid #eee;">
            <img
                src="{{ $serviceProvider->logo }}"
                alt="logo"
                width="320"
                height="180"
                decoding="async"
                fetchpriority="high"
                style="display:block;width:100%;height:auto;aspect-ratio:16/9;object-fit:contain;background:#f3f3f3;"
            >
        </div>

        <h1>{{ $serviceProvider->name }}</h1>

        @if($serviceProvider->short_description)
            <p class="muted" style="margin:0 0 8px 0">{{ $serviceProvider->short_description }}</p>
        @endif

        <p class="muted" style="margin:8px 0 0; font-size:14px;">
            Category: {{ optional($serviceProvider->category)->name }}
        </p>
    </article>

    <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"Organization",
          "name":"{{ addslashes($serviceProvider->name) }}"
    }
    </script>
@endsection
