@props(['awards' => []])

<section class="block" id="awards" aria-labelledby="awards-title">
    <div class="wrap">
        <div class="head">
            <h2 id="awards-title">Awards &amp; Certificates</h2>
            <p>Certifications, achievements, and recognition.</p>
        </div>

        @if ($awards)
            <div class="carousel awards-carousel">
                <div
                    class="track awards-track"
                    id="awardsTrack"
                    role="region"
                    aria-label="Awards and certificates"
                    aria-roledescription="carousel"
                    tabindex="0"
                >
                    @foreach ($awards as $award)
                        <details class="award-card">
                            <summary class="award-summary">
                                <span class="award-image">
                                    <img
                                        src="{{ asset($award['image']) }}"
                                        alt="{{ $award['title'] }} certificate"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </span>
                                <div class="award-details">
                                    <h3>{{ $award['title'] }}</h3>
                                    @if (!empty($award['issuer']))
                                        <span class="award-issuer">{{ $award['issuer'] }}</span>
                                    @endif
                                    @if (!empty($award['date']))
                                        <span class="award-date">{{ $award['date'] }}</span>
                                    @endif
                                    <span class="award-toggle">
                                        <span class="award-toggle-open">View details</span>
                                        <span class="award-toggle-close">Hide details</span>
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </span>
                            </summary>
                            <div class="award-expanded">
                                @if (!empty($award['description']))
                                    <p class="award-description">{{ $award['description'] }}</p>
                                @endif
                                <a
                                    class="award-full"
                                    href="{{ asset($award['image']) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View full certificate <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        </details>
                    @endforeach
                </div>
                <button class="arrow award-arrow prev" id="awardsPrev" type="button" aria-label="Previous award" aria-controls="awardsTrack">←</button>
                <button class="arrow award-arrow next" id="awardsNext" type="button" aria-label="Next award" aria-controls="awardsTrack">→</button>
            </div>
            <div class="car-ctl awards-controls" id="awardsCtl" hidden>
                <div class="progress" aria-hidden="true"><i id="awardsBar"></i></div>
            </div>
        @else
            <div class="awards-empty">
                <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <path d="M12 5h16l9 9v29H12V5Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                    <path d="M28 5v10h9M18 25h13M18 32h13" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="m18 18 2 2 4-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <p>Certificates and other achievements will be featured here.</p>
            </div>
        @endif
    </div>
</section>