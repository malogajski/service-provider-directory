@extends('layouts.app', ['title' => 'Providers'])

@section('content')
    <form class="filter" method="get" action="{{ route('service-providers.index') }}" aria-label="Filter providers">
        <label for="category">Category:</label>
        <select id="category" name="category" onchange="this.form.submit()">
            <option value="">All</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(($categoryId ?? null) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <noscript>
            <button type="submit">Apply</button>
        </noscript>
    </form>

    <section class="grid" aria-label="Providers list">
        @foreach ($serviceProviders as $serviceProvider)
            @php $isLcp = $loop->first; @endphp
            <article class="card">
                <a href="{{ route('service-providers.show', $serviceProvider->id) }}">
                    <img
                        src="{{ $serviceProvider->logo ?? 'https://placehold.co/320x180' }}"
                        alt="{{ $serviceProvider->name }} logo"
                        width="320"
                        height="180"
                        decoding="async" {!! $isLcp ? 'fetchpriority="high"' : 'loading="lazy"' !!}>
                </a>

                <h2 class="card-title">
                    <a href="{{ route('service-providers.show', $serviceProvider->id) }}">{{ $serviceProvider->name }}</a>
                </h2>

                @if($serviceProvider->short_description)
                    <p class="muted">{{ $serviceProvider->short_description }}</p>
                @endif

                <p class="muted">Category: {{ optional($serviceProvider->category)->name }}</p>
            </article>
        @endforeach
    </section>

    <nav role="navigation" aria-label="Pagination">
        {{ $serviceProviders->onEachSide(1)->links('pagination::minimal-touch') }}
    </nav>
@endsection
