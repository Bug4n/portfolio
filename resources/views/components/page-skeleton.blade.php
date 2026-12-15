@once
    <style>
        html.page-loading {
            overflow: hidden;
        }

        .page-skeleton {
            position: fixed;
            inset: 0;
            z-index: 1000;
            overflow: hidden;
            overscroll-behavior: contain;
            background: var(--bg, #1C1F26);
            opacity: 1;
            transition: opacity .3s ease;
        }

        .page-skeleton.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .skeleton-layout {
            width: min(70rem, calc(100% - 32px));
            margin-inline: auto;
            padding-top: 1rem;
        }

        .skeleton-shape {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            background: var(--line, #2D323D);
        }

        .skeleton-shape::after {
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .12), transparent);
            animation: skeleton-shimmer 1.35s ease-in-out infinite;
            content: "";
        }

        @keyframes skeleton-shimmer {
            to {
                transform: translateX(100%);
            }
        }

        .skeleton-topbar {
            display: flex;
            height: 60px;
            align-items: center;
            gap: .8rem;
            margin-bottom: clamp(2rem, 4vw, 4rem);
            padding: .45rem .8rem;
            border-radius: 999px;
            background: var(--well, #181B21);
        }

        .skeleton-mark {
            width: 42px;
            height: 42px;
            flex: none;
            border-radius: 14px;
        }

        .skeleton-brand-copy {
            display: grid;
            width: 116px;
            gap: .35rem;
        }

        .skeleton-name {
            width: 90px;
            height: 12px;
        }

        .skeleton-role {
            width: 58px;
            height: 8px;
            border-radius: 8px;
        }

        .skeleton-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-left: auto;
        }

        .skeleton-nav-item {
            width: 66px;
            height: 12px;
            border-radius: 8px;
        }

        .skeleton-nav-item:last-child {
            width: 94px;
            height: 34px;
            border-radius: 999px;
        }

        .skeleton-hero {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: var(--s4, 2.5rem);
        }

        .skeleton-copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .skeleton-kicker {
            width: 96px;
            height: 14px;
            border-radius: 8px;
        }

        .skeleton-heading {
            width: min(100%, 520px);
            height: clamp(58px, 8vw, 96px);
            border-radius: 16px;
        }

        .skeleton-line {
            width: min(100%, 440px);
            height: 14px;
            border-radius: 8px;
        }

        .skeleton-line.short {
            width: min(76%, 340px);
        }

        .skeleton-actions {
            display: flex;
            gap: 1rem;
            margin-top: .3rem;
        }

        .skeleton-action {
            width: 142px;
            height: 48px;
            border-radius: 14px;
        }

        .skeleton-chips {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            margin-top: .4rem;
        }

        .skeleton-chip {
            width: 116px;
            height: 32px;
            border-radius: 10px;
        }

        .skeleton-chip:nth-child(2) {
            width: 124px;
        }

        .skeleton-chip:nth-child(3) {
            width: 136px;
        }

        .skeleton-photo {
            width: min(100%, 320px);
            aspect-ratio: 4 / 5;
            justify-self: center;
            border-radius: 30px;
        }

        .skeleton-section {
            margin-top: clamp(2.5rem, 5vw, 4.5rem);
        }

        .skeleton-section-heading {
            display: grid;
            gap: .7rem;
            margin-bottom: 1.5rem;
        }

        .skeleton-title {
            width: 230px;
            height: 28px;
        }

        .skeleton-subtitle {
            width: min(100%, 460px);
            height: 13px;
            border-radius: 8px;
        }

        .skeleton-projects {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.5rem;
        }

        .skeleton-project {
            padding: .7rem;
            border: 1px solid var(--line, #2D323D);
            border-radius: 24px;
            background: var(--bg, #1C1F26);
        }

        .skeleton-project-image {
            aspect-ratio: 16 / 10;
            border-radius: 17px;
        }

        .skeleton-project-lines {
            display: grid;
            gap: .7rem;
            padding: 1rem .5rem .4rem;
        }

        .skeleton-project-title {
            width: 64%;
            height: 16px;
        }

        .skeleton-project-line {
            width: 100%;
            height: 11px;
            border-radius: 8px;
        }

        .skeleton-project-line.short {
            width: 72%;
        }

        .skeleton-lower {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .skeleton-lower-item {
            height: 74px;
            border-radius: 16px;
        }

        .skeleton-awards {
            display: flex;
            gap: 1.5rem;
            overflow: hidden;
        }

        .skeleton-award {
            flex: 0 0 calc((100% - 3rem) / 3);
            padding: .7rem;
            border: 1px solid var(--line, #2D323D);
            border-radius: 24px;
            background: var(--bg, #1C1F26);
        }

        .skeleton-award-image {
            aspect-ratio: 4 / 3;
            border-radius: 17px;
        }

        .skeleton-award-title {
            width: 68%;
            height: 16px;
            margin-top: 1rem;
        }

        .skeleton-award-line {
            width: 48%;
            height: 11px;
            margin-top: .7rem;
            border-radius: 8px;
        }

        @media (max-width: 50rem) {
            .skeleton-hero {
                grid-template-columns: minmax(0, 1fr);
                gap: 1.5rem;
            }

            .skeleton-photo {
                width: min(68%, 280px);
            }

            .skeleton-projects,
            .skeleton-lower {
                grid-template-columns: minmax(0, 1fr);
            }

            .skeleton-project:not(:first-child),
            .skeleton-lower-item:not(:first-child) {
                display: none;
            }

            .skeleton-award {
                flex-basis: calc((100% - 1.5rem) / 2);
            }
        }

        @media (max-width: 36rem) {
            .skeleton-topbar {
                margin-bottom: 2rem;
            }

            .skeleton-nav {
                display: none;
            }

            .skeleton-actions {
                width: 100%;
            }

            .skeleton-action {
                width: 50%;
            }

            .skeleton-award {
                flex-basis: 86%;
            }

            .skeleton-award:not(:first-child) {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .skeleton-shape::after {
                animation: none;
            }
        }
    </style>

    <div class="page-skeleton" id="pageSkeleton" role="status" aria-label="Loading portfolio">
        <div class="skeleton-layout" aria-hidden="true">
            <div class="skeleton-topbar">
                <span class="skeleton-shape skeleton-mark"></span>
                <span class="skeleton-brand-copy">
                    <span class="skeleton-shape skeleton-name"></span>
                    <span class="skeleton-shape skeleton-role"></span>
                </span>
                <span class="skeleton-nav">
                    <span class="skeleton-shape skeleton-nav-item"></span>
                    <span class="skeleton-shape skeleton-nav-item"></span>
                    <span class="skeleton-shape skeleton-nav-item"></span>
                    <span class="skeleton-shape skeleton-nav-item"></span>
                </span>
            </div>
            <div class="skeleton-hero">
                <div class="skeleton-copy">
                    <span class="skeleton-shape skeleton-kicker"></span>
                    <span class="skeleton-shape skeleton-heading"></span>
                    <span class="skeleton-shape skeleton-line"></span>
                    <span class="skeleton-shape skeleton-line short"></span>
                    <span class="skeleton-actions">
                        <span class="skeleton-shape skeleton-action"></span>
                        <span class="skeleton-shape skeleton-action"></span>
                    </span>
                    <span class="skeleton-chips">
                        <span class="skeleton-shape skeleton-chip"></span>
                        <span class="skeleton-shape skeleton-chip"></span>
                        <span class="skeleton-shape skeleton-chip"></span>
                    </span>
                </div>
                <span class="skeleton-shape skeleton-photo"></span>
            </div>
            <div class="skeleton-section">
                <div class="skeleton-section-heading">
                    <span class="skeleton-shape skeleton-title"></span>
                    <span class="skeleton-shape skeleton-subtitle"></span>
                </div>
                <div class="skeleton-projects">
                    @for ($card = 0; $card < 3; $card++)
                        <div class="skeleton-project">
                            <div class="skeleton-shape skeleton-project-image"></div>
                            <div class="skeleton-project-lines">
                                <span class="skeleton-shape skeleton-project-title"></span>
                                <span class="skeleton-shape skeleton-project-line"></span>
                                <span class="skeleton-shape skeleton-project-line short"></span>
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="skeleton-lower">
                    <span class="skeleton-shape skeleton-lower-item"></span>
                    <span class="skeleton-shape skeleton-lower-item"></span>
                    <span class="skeleton-shape skeleton-lower-item"></span>
                </div>
            </div>
            <div class="skeleton-section">
                <div class="skeleton-section-heading">
                    <span class="skeleton-shape skeleton-title"></span>
                    <span class="skeleton-shape skeleton-subtitle"></span>
                </div>
                <div class="skeleton-awards">
                    @for ($card = 0; $card < 3; $card++)
                        <div class="skeleton-award">
                            <div class="skeleton-shape skeleton-award-image"></div>
                            <div class="skeleton-shape skeleton-award-title"></div>
                            <div class="skeleton-shape skeleton-award-line"></div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
    <noscript><style>.page-skeleton{display:none!important}</style></noscript>

    <script>
        (() => {
            const pageSkeleton = document.getElementById('pageSkeleton');
            const skeletonStartedAt = performance.now();
            let dismissalScheduled = false;

            document.documentElement.classList.add('page-loading');

            function dismissPageSkeleton() {
                if (dismissalScheduled) {
                    return;
                }

                dismissalScheduled = true;
                const minimumVisibleMs = 350;
                const remainingMs = Math.max(0, minimumVisibleMs - (performance.now() - skeletonStartedAt));

                window.setTimeout(() => {
                    pageSkeleton.classList.add('is-hidden');
                    pageSkeleton.setAttribute('aria-hidden', 'true');
                    document.documentElement.classList.remove('page-loading');
                }, remainingMs);
            }

            if (document.readyState === 'complete') {
                dismissPageSkeleton();
            } else {
                window.addEventListener('load', dismissPageSkeleton, { once: true });
            }

            window.setTimeout(dismissPageSkeleton, 3500);
        })();
    </script>
@endonce