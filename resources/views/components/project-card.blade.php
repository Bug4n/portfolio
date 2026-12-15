@props(['project'])

@php($cover = $project['media'][0] ?? null)

<button
    class="card"
    type="button"
    data-id="{{ $project['id'] }}"
    data-cat="{{ $project['cat'] }}"
    data-title="{{ $project['title'] }}"
    role="group"
    aria-roledescription="slide"
    aria-label="{{ $project['title'] }}"
>
    <span class="media">
        @if ($cover)
            @if ($cover['type'] === 'video')
                <video src="{{ $cover['src'] }}" muted playsinline preload="metadata"></video>
            @else
                <img src="{{ $cover['src'] }}" alt="{{ $cover['alt'] ?? '' }}" loading="lazy">
            @endif
        @else
            <span class="project-placeholder">
                <span class="placeholder-icon" aria-hidden="true">&lt;/&gt;</span>
                <span>Project screenshots coming soon</span>
            </span>
        @endif
        @if (in_array('video', array_column($project['media'], 'type'), true))
            <span class="badge">Video</span>
        @endif
    </span>
    <span class="card-body">
        <h3>{{ $project['title'] }}</h3>
        <span class="project-category">{{ $project['category'] }} <span aria-hidden="true">·</span> {{ $project['role'] }}</span>
        <p>{{ $project['summary'] }}</p>
        <span class="tag-caption">{{ $project['stack'] ? 'Technology stack' : 'Project focus' }}</span>
        <ul class="tags">
            @foreach (($project['stack'] ?: $project['tools']) as $tool)
                <li>{{ $tool }}</li>
            @endforeach
        </ul>
        <span class="more">View project <span aria-hidden="true">↗</span></span>
    </span>
</button>
