const copyrightYear = document.querySelector('#copyright-year');

if (copyrightYear) {
    copyrightYear.textContent = String(new Date().getFullYear());
}

const categories = {
    all: 'All projects',
    web: 'Websites and portals',
    sys: 'Systems',
};
const projects = window.portfolioProjects;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const grid = document.querySelector('#grid');
const filters = document.querySelector('#filters');
const statusElement = document.querySelector('#status');
let currentCategory = 'all';
let openProjectIndex = -1;
let currentMediaIndex = 0;

function escapeHtml(value) {
    return String(value).replace(/[&<>"]/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
    })[character]);
}

function projectPlaceholder() {
    return `
        <div class="project-placeholder">
            <span class="placeholder-icon" aria-hidden="true">&lt;/&gt;</span>
            <span>Project screenshots coming soon</span>
        </div>
    `;
}

function renderMedia(media, showControls) {
    if (media.type === 'video') {
        return `<video src="${escapeHtml(media.src)}" ${showControls ? 'controls' : 'muted'} playsinline preload="metadata"></video>`;
    }

    return `<img src="${escapeHtml(media.src)}" alt="${escapeHtml(media.alt || '')}" loading="lazy">`;
}

function renderFilters() {
    filters.innerHTML = Object.entries(categories)
        .map(([key, label]) => `
            <button class="chip" type="button" data-k="${key}" aria-pressed="${key === currentCategory}">
                ${label}
            </button>
        `)
        .join('');
}

function getVisibleProjects() {
    return projects.filter((project) => currentCategory === 'all' || project.cat === currentCategory);
}

function renderProjectGrid(keepScrollPosition) {
    const visibleProjects = getVisibleProjects();
    const previousScrollPosition = grid.scrollLeft;
    let position = 0;

    grid.querySelectorAll('.card').forEach((card) => {
        const isVisible = currentCategory === 'all' || card.dataset.cat === currentCategory;
        card.hidden = !isVisible;

        if (isVisible) {
            position += 1;
            card.setAttribute('aria-label', `${position} of ${visibleProjects.length}: ${card.dataset.title}`);
        }
    });

    const categoryLabel = currentCategory === 'all' ? '' : ` in ${categories[currentCategory]}`;
    statusElement.textContent = `Showing ${visibleProjects.length} of ${projects.length} projects${categoryLabel}.`;
    grid.scrollLeft = keepScrollPosition ? previousScrollPosition : 0;
    updateProjectControls();
}

function getProjectStepPixels() {
    const firstVisibleCard = grid.querySelector('.card:not([hidden])');

    if (!firstVisibleCard) {
        return grid.clientWidth;
    }

    const styles = window.getComputedStyle(grid);
    const gap = Number.parseFloat(styles.columnGap) || 0;
    const padding = Number.parseFloat(styles.paddingLeft) + Number.parseFloat(styles.paddingRight);
    const itemWidth = firstVisibleCard.offsetWidth + gap;
    const itemsPerStep = Math.max(1, Math.floor((grid.clientWidth - padding + gap) / itemWidth + 0.01));

    return itemWidth * itemsPerStep;
}

function updateProjectControls() {
    const maxScroll = grid.scrollWidth - grid.clientWidth;
    const scrollPosition = grid.scrollLeft;
    const controls = document.querySelector('#ctl');
    const progressBar = document.querySelector('#bar');

    controls.hidden = maxScroll <= 2;

    const progressWidth = Math.max(12, Math.min(100, grid.clientWidth / grid.scrollWidth * 100));
    progressBar.style.width = `${progressWidth}%`;
    progressBar.style.left = `${maxScroll > 0 ? scrollPosition / maxScroll * (100 - progressWidth) : 0}%`;
}

function moveProjects(direction) {
    const maxScroll = grid.scrollWidth - grid.clientWidth;
    const scrollPosition = grid.scrollLeft;
    const behavior = reduceMotion ? 'auto' : 'smooth';

    if (maxScroll <= 2) {
        return;
    }

    if (direction < 0 && scrollPosition <= 2) {
        grid.scrollTo({ left: maxScroll, behavior });

        return;
    }

    if (direction > 0 && scrollPosition >= maxScroll - 2) {
        grid.scrollTo({ left: 0, behavior });

        return;
    }

    grid.scrollBy({ left: direction * getProjectStepPixels(), behavior });
}

filters.addEventListener('click', (event) => {
    const button = event.target.closest('.chip');

    if (!button) {
        return;
    }

    currentCategory = button.dataset.k;
    renderFilters();
    renderProjectGrid(false);
});

document.querySelector('#cPrev').addEventListener('click', () => moveProjects(-1));
document.querySelector('#cNext').addEventListener('click', () => moveProjects(1));
grid.addEventListener('scroll', () => window.requestAnimationFrame(updateProjectControls), { passive: true });
window.addEventListener('resize', updateProjectControls);
document.querySelector('#carousel').addEventListener('keydown', (event) => {
    if (event.key === 'ArrowRight') {
        event.preventDefault();
        moveProjects(1);
    }

    if (event.key === 'ArrowLeft') {
        event.preventDefault();
        moveProjects(-1);
    }
});

const awardsTrack = document.querySelector('#awardsTrack');

if (awardsTrack) {
    const awardsPrevious = document.querySelector('#awardsPrev');
    const awardsNext = document.querySelector('#awardsNext');
    const awardsControls = document.querySelector('#awardsCtl');
    const awardsProgressBar = document.querySelector('#awardsBar');

    function getAwardStepPixels() {
        const firstAward = awardsTrack.querySelector('.award-card');

        if (!firstAward) {
            return awardsTrack.clientWidth;
        }

        const gap = Number.parseFloat(window.getComputedStyle(awardsTrack).columnGap) || 0;

        return firstAward.getBoundingClientRect().width + gap;
    }

    function updateAwardControls() {
        const maxScroll = awardsTrack.scrollWidth - awardsTrack.clientWidth;
        const scrollPosition = awardsTrack.scrollLeft;
        const canScroll = maxScroll > 2;

        awardsPrevious.hidden = !canScroll;
        awardsNext.hidden = !canScroll;
        awardsControls.hidden = !canScroll;

        if (!canScroll) {
            return;
        }

        const progressWidth = Math.max(12, Math.min(100, awardsTrack.clientWidth / awardsTrack.scrollWidth * 100));

        awardsProgressBar.style.width = `${progressWidth}%`;
        awardsProgressBar.style.left = `${scrollPosition / maxScroll * (100 - progressWidth)}%`;
    }

    function moveAwards(direction) {
        const maxScroll = awardsTrack.scrollWidth - awardsTrack.clientWidth;
        const scrollPosition = awardsTrack.scrollLeft;

        if (maxScroll <= 2) {
            return;
        }

        const behavior = reduceMotion ? 'auto' : 'smooth';

        if (direction < 0 && scrollPosition <= 2) {
            awardsTrack.scrollTo({ left: maxScroll, behavior });

            return;
        }

        if (direction > 0 && scrollPosition >= maxScroll - 2) {
            awardsTrack.scrollTo({ left: 0, behavior });

            return;
        }

        awardsTrack.scrollBy({ left: direction * getAwardStepPixels(), behavior });
    }

    awardsPrevious.addEventListener('click', () => moveAwards(-1));
    awardsNext.addEventListener('click', () => moveAwards(1));
    awardsTrack.addEventListener('scroll', () => window.requestAnimationFrame(updateAwardControls), { passive: true });
    awardsTrack.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            moveAwards(1);
        }

        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            moveAwards(-1);
        }
    });
    window.addEventListener('resize', updateAwardControls);
    updateAwardControls();
}

const dialog = document.querySelector('#dlg');

function renderProjectDialog() {
    const visibleProjects = getVisibleProjects();
    const project = visibleProjects[openProjectIndex];

    if (!project) {
        return;
    }

    document.querySelector('#dTitle').textContent = project.title;
    document.querySelector('#dRole').textContent = `${project.category} · ${project.role}`;
    document.querySelector('#dProblem').textContent = project.problem;
    document.querySelector('#dDid').textContent = project.did;
    document.querySelector('#dResult').textContent = project.result;

    const projectDetails = project.stack.length ? project.stack : project.tools;
    const detailsHeading = project.stack.length ? 'Technologies' : 'Project focus';

    document.querySelector('#dToolsHeading').textContent = detailsHeading;
    document.querySelector('#dTools').innerHTML = projectDetails
        .map((detail) => `<li>${escapeHtml(detail)}</li>`)
        .join('');

    const liveLink = document.querySelector('#dLiveLink');

    if (project.url) {
        liveLink.href = project.url;
        liveLink.hidden = false;
    } else {
        liveLink.removeAttribute('href');
        liveLink.hidden = true;
    }

    const media = project.media.filter((item) => item.src);

    if (currentMediaIndex >= media.length) {
        currentMediaIndex = 0;
    }

    const hasMultipleMedia = media.length > 1;
    const stage = document.querySelector('#dStage');
    const mediaContent = media.length ? renderMedia(media[currentMediaIndex], true) : projectPlaceholder();
    const mediaControls = hasMultipleMedia
        ? `
            <button class="mnav prev" type="button" data-m="-1" aria-label="Previous image or video">←</button>
            <button class="mnav next" type="button" data-m="1" aria-label="Next image or video">→</button>
            <span class="count">${currentMediaIndex + 1} / ${media.length}</span>
        `
        : '';

    stage.innerHTML = mediaContent + mediaControls;

    document.querySelector('#dThumbs').innerHTML = hasMultipleMedia
        ? media.map((item, index) => `
            <button
                type="button"
                data-i="${index}"
                aria-pressed="${index === currentMediaIndex}"
                aria-label="Show ${item.type} ${index + 1} of ${media.length}"
            >
                ${item.type === 'video' ? '▶ Video' : `<img src="${escapeHtml(item.src)}" alt="">`}
            </button>
        `).join('')
        : '';

    document.querySelector('#dPrev').disabled = visibleProjects.length < 2;
    document.querySelector('#dNext').disabled = visibleProjects.length < 2;
}

function openProject(projectId) {
    const visibleProjects = getVisibleProjects();

    openProjectIndex = visibleProjects.findIndex((project) => project.id === projectId);
    currentMediaIndex = 0;
    renderProjectDialog();

    if (!dialog.open) {
        dialog.showModal();
    }
}

function stepProject(direction) {
    const projectCount = getVisibleProjects().length;

    openProjectIndex = (openProjectIndex + direction + projectCount) % projectCount;
    currentMediaIndex = 0;
    renderProjectDialog();
}

grid.addEventListener('click', (event) => {
    const card = event.target.closest('.card');

    if (card) {
        openProject(card.dataset.id);
    }
});

document.querySelector('#dClose').addEventListener('click', () => dialog.close());
dialog.addEventListener('click', (event) => {
    if (event.target === dialog) {
        dialog.close();
    }
});
dialog.addEventListener('close', () => renderProjectGrid(true));
document.querySelector('#dPrev').addEventListener('click', () => stepProject(-1));
document.querySelector('#dNext').addEventListener('click', () => stepProject(1));
document.querySelector('#dThumbs').addEventListener('click', (event) => {
    const button = event.target.closest('button');

    if (button) {
        currentMediaIndex = Number(button.dataset.i);
        renderProjectDialog();
    }
});
document.querySelector('#dStage').addEventListener('click', (event) => {
    const button = event.target.closest('.mnav');

    if (!button) {
        return;
    }

    const mediaCount = getVisibleProjects()[openProjectIndex].media.filter((item) => item.src).length;

    currentMediaIndex = (currentMediaIndex + Number(button.dataset.m) + mediaCount) % mediaCount;
    renderProjectDialog();
});
document.querySelector('.back-to-top').addEventListener('click', () => {
    document.querySelector('#top').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
});
dialog.addEventListener('keydown', (event) => {
    if (event.target.closest('video,input')) {
        return;
    }

    if (event.key === 'ArrowLeft') {
        stepProject(-1);
    }

    if (event.key === 'ArrowRight') {
        stepProject(1);
    }
});

const navigationLinks = [...document.querySelectorAll('nav a')];
const observedSections = ['projects', 'services', 'skills', 'about', 'awards', 'contact']
    .map((id) => document.getElementById(id));

if ('IntersectionObserver' in window) {
    const navigationObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            navigationLinks.forEach((link) => link.removeAttribute('aria-current'));

            const activeLink = navigationLinks.find((link) => link.getAttribute('href') === `#${entry.target.id}`);

            if (activeLink) {
                activeLink.setAttribute('aria-current', 'true');
            }
        });
    }, { rootMargin: '-45% 0px -50% 0px' });

    observedSections.forEach((section) => navigationObserver.observe(section));
}

function initializeHeroAnimation() {
    const hero = document.querySelector('.hero');
    const canvas = document.querySelector('#fx');
    const context = canvas.getContext('2d');
    let width = 0;
    let height = 0;
    let pixelRatio = 1;
    let particles = [];
    let animationFrame = 0;
    let isRunning = false;
    let previousFrameTime = 0;
    let mousePosition = null;
    const linkDistance = 130;
    const cursorDistance = 170;

    function drawParticles() {
        context.clearRect(0, 0, width, height);

        for (let index = 0; index < particles.length; index += 1) {
            const particle = particles[index];

            for (let nextIndex = index + 1; nextIndex < particles.length; nextIndex += 1) {
                const nextParticle = particles[nextIndex];
                const deltaX = particle.x - nextParticle.x;
                const deltaY = particle.y - nextParticle.y;
                const distance = Math.hypot(deltaX, deltaY);

                if (distance < linkDistance) {
                    context.strokeStyle = `rgba(79,131,240,${(0.3 * (1 - distance / linkDistance)).toFixed(3)})`;
                    context.lineWidth = 1;
                    context.beginPath();
                    context.moveTo(particle.x, particle.y);
                    context.lineTo(nextParticle.x, nextParticle.y);
                    context.stroke();
                }
            }

            if (mousePosition) {
                const distance = Math.hypot(particle.x - mousePosition.x, particle.y - mousePosition.y);

                if (distance < cursorDistance) {
                    context.strokeStyle = `rgba(141,176,255,${(0.55 * (1 - distance / cursorDistance)).toFixed(3)})`;
                    context.lineWidth = 1.2;
                    context.beginPath();
                    context.moveTo(particle.x, particle.y);
                    context.lineTo(mousePosition.x, mousePosition.y);
                    context.stroke();
                }
            }
        }

        particles.forEach((particle) => {
            context.fillStyle = particle.accent ? '#4F83F0' : '#4A5266';
            context.beginPath();
            context.arc(particle.x, particle.y, particle.radius, 0, 6.2832);
            context.fill();
        });
    }

    function resizeCanvas() {
        pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
        width = hero.clientWidth;
        height = hero.clientHeight;
        canvas.width = width * pixelRatio;
        canvas.height = height * pixelRatio;
        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

        const particleCount = Math.max(22, Math.min(70, Math.round(width * height / 15000)));

        while (particles.length < particleCount) {
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                velocityX: (Math.random() - 0.5) * 28,
                velocityY: (Math.random() - 0.5) * 28,
                radius: 1.4 + Math.random() * 1.8,
                accent: Math.random() < 0.18,
            });
        }

        particles.length = particleCount;

        if (!isRunning) {
            drawParticles();
        }
    }

    function animate(frameTime) {
        const elapsedSeconds = Math.min(0.05, (frameTime - previousFrameTime) / 1000 || 0);

        previousFrameTime = frameTime;

        particles.forEach((particle) => {
            particle.x += particle.velocityX * elapsedSeconds;
            particle.y += particle.velocityY * elapsedSeconds;

            if (particle.x < -10) {
                particle.x = width + 10;
            } else if (particle.x > width + 10) {
                particle.x = -10;
            }

            if (particle.y < -10) {
                particle.y = height + 10;
            } else if (particle.y > height + 10) {
                particle.y = -10;
            }

            if (mousePosition) {
                const deltaX = mousePosition.x - particle.x;
                const deltaY = mousePosition.y - particle.y;
                const distance = Math.hypot(deltaX, deltaY);

                if (distance < cursorDistance && distance > 1) {
                    particle.x += deltaX / distance * 8 * elapsedSeconds;
                    particle.y += deltaY / distance * 8 * elapsedSeconds;
                }
            }
        });

        drawParticles();
        animationFrame = isRunning ? window.requestAnimationFrame(animate) : 0;
    }

    function startAnimation() {
        if (reduceMotion || isRunning || document.hidden) {
            return;
        }

        isRunning = true;
        previousFrameTime = window.performance.now();
        animationFrame = window.requestAnimationFrame(animate);
    }

    function stopAnimation() {
        isRunning = false;
        window.cancelAnimationFrame(animationFrame);
    }

    hero.addEventListener('pointermove', (event) => {
        const bounds = hero.getBoundingClientRect();

        mousePosition = {
            x: event.clientX - bounds.left,
            y: event.clientY - bounds.top,
        };
    });
    hero.addEventListener('pointerleave', () => {
        mousePosition = null;
    });

    if ('ResizeObserver' in window) {
        new ResizeObserver(resizeCanvas).observe(hero);
    } else {
        window.addEventListener('resize', resizeCanvas);
    }

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                startAnimation();
            } else {
                stopAnimation();
            }
        }).observe(hero);
    } else {
        startAnimation();
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopAnimation();
        } else {
            startAnimation();
        }
    });

    resizeCanvas();
    startAnimation();
}

renderFilters();
renderProjectGrid(false);
initializeHeroAnimation();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/service-worker.js').catch((error) => {
            console.error('Service worker registration failed.', error);
        });
    }, { once: true });
}
