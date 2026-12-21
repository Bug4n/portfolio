<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Von Cedric P. Miranda | Web Developer Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" media="print" onload="this.onload=null;this.media='all'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"></noscript>
@vite(['resources/css/portfolio.css', 'resources/js/portfolio.js'])
<style>
#dStage img{cursor:zoom-in}
#dlg.image-expanded{width:min(70rem,calc(100% - 24px))}
#dlg.image-expanded .dlg{grid-template-columns:minmax(0,1fr)}
#dlg.image-expanded .info{display:none}
#dlg.image-expanded .big{aspect-ratio:16/9;max-height:65vh}
#dlg.image-expanded .big img{cursor:zoom-out}
</style>

</head>
<body>
<x-page-skeleton />
<a class="skip" href="#projects">Skip to my work</a>

<x-site-header name="Von Cedric P. Miranda" role="Web developer · IT student" />

<main id="top">
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero-bg" aria-hidden="true">
      <svg viewBox="0 0 1200 640" preserveAspectRatio="xMidYMid slice" id="heroDeco">
        <defs><pattern id="dots" width="30" height="30" patternUnits="userSpaceOnUse"><circle cx="3" cy="3" r="1.5" fill="#2B303B"/></pattern></defs>
        <rect width="1200" height="640" fill="url(#dots)"/>
        <g class="rings" fill="none" stroke="#262B36" stroke-width="2">
          <circle cx="930" cy="330" r="150"/><circle cx="930" cy="330" r="230" stroke-dasharray="6 14"/><circle cx="930" cy="330" r="320"/><circle cx="930" cy="330" r="420" stroke-dasharray="2 12"/>
        </g>
        <g fill="none" stroke="#2D3340" stroke-width="2.5" stroke-linejoin="round">
          <path d="M0 36 H220 L258 66 H470 L500 36 H650"/>  
        </g>
        <g fill="#2F6BE0" opacity=".85"><circle class="pulse" cx="650" cy="36" r="6"/></g>
        <g fill="#363C4A"><circle cx="220" cy="36" r="5"/><circle cx="470" cy="66" r="5"/></g>
      </svg>
      <canvas id="fx"></canvas>
    </div>

    <div class="wrap hero-grid">
      <div class="hero-copy">
        <p class="eyebrow">Web developer · IT student</p>
        <span class="availability">Open to internships, collaborations, and projects</span>
        <h1 id="hero-title">Building practical digital solutions for real-world problems.</h1>
        <p class="lede">I develop websites and web-based systems that help organizations manage information, simplify workflows, and improve everyday operations.</p>
        <div class="actions">
          <a class="btn primary" href="#projects">Explore my work <span aria-hidden="true">↗</span></a>
          @if (file_exists(public_path('files/resume.pdf')))
            <a class="btn" href="{{ asset('files/resume.pdf') }}" download>Download resume <span aria-hidden="true">↓</span></a>
          @else
            <span class="btn resume-placeholder" aria-disabled="true" title="Add your resume at public/files/resume.pdf">Resume coming soon <span aria-hidden="true">↓</span></span>
          @endif
          <a class="btn" href="#contact">Contact me</a>
        </div>
        <ul class="areas" aria-label="Areas of work">
          <li>Websites and portals</li>
          <li>Business systems</li>
          <li>Education technology</li>
        </ul>
      </div>

      <figure class="portrait">
        <div class="frame">
          <div class="photo">
            @if (file_exists(public_path('images/portrait.jpg')))
              <img src="{{ asset('images/portrait.jpg') }}" alt="Portrait of Von Cedric P. Miranda">
            @else
              <div class="ph">
                <svg viewBox="0 0 200 250" aria-hidden="true"><circle cx="100" cy="92" r="44" fill="#2D323D"/><path d="M14 250c0-58 38-92 86-92s86 34 86 92z" fill="#2D323D"/></svg>
                <span><b>Professional portrait coming soon</b><br>Add a portrait at public/images/portrait.jpg.</span>
              </div>
            @endif
            <div class="namechip"><b>Von Cedric P. Miranda</b><span>Web developer · IT student</span></div>
          </div>
        </div>
      </figure>
    </div>

  </section>

  <section class="block" id="projects" aria-labelledby="projects-title">
    <div class="wrap">
      <div class="head">
        <h2 id="projects-title">Selected projects</h2>
        <p>Explore the challenge, contribution, outcome, and available project imagery.</p>
      </div>
      <div class="filters" id="filters" role="group" aria-label="Filter projects by type"></div>
      <p class="status" id="status" aria-live="polite"></p>
      <div class="carousel" id="carousel" role="region" aria-roledescription="carousel" aria-label="Projects">
        <div class="track" id="grid">
          @foreach ($projects as $project)
            <x-project-card :project="$project" />
          @endforeach
        </div>
        <div class="car-ctl" id="ctl">
          <button class="arrow" id="cPrev" type="button" aria-label="Previous projects">←</button>
          <div class="progress" aria-hidden="true"><i id="bar"></i></div>
          <button class="arrow" id="cNext" type="button" aria-label="Next projects">→</button>
        </div>
      </div>
    </div>
  </section>

  <section class="block" id="services" aria-labelledby="services-title">
    <div class="wrap">
      <div class="head">
        <h2 id="services-title">Services</h2>
        <p>Web development focused on clear interfaces and useful day-to-day workflows.</p>
      </div>
      <div class="services">
        <article class="svc">
          <svg viewBox="0 0 32 32" aria-hidden="true"><rect x="3" y="5" width="26" height="17" rx="2"/><path d="M11 27h10M16 22v5"/></svg>
          <h3>Websites and portals</h3>
          <p>Responsive websites that make information easy to find and use.</p>
          <ul class="tags"><li>Laravel</li><li>PHP</li><li>JavaScript</li></ul>
        </article>
        <article class="svc">
          <svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="12"/><path d="M10.5 16.5l4 4 7-8"/></svg>
          <h3>Custom web systems</h3>
          <p>Purpose-built applications for managing records, tasks, and information.</p>
          <ul class="tags"><li>Workflows</li><li>Case records</li><li>Portals</li></ul>
        </article>
        <article class="svc">
          <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3l11 4v8c0 7-5 12-11 14C10 27 5 22 5 15V7z"/><path d="M12 15l3 3 5-6"/></svg>
          <h3>Database design &amp; management</h3>
          <p>Organized data structures that help applications keep information clear and dependable.</p>
          <ul class="tags"><li>MySQL</li><li>PHP</li><li>Data workflows</li></ul>
        </article>
        <article class="svc">
          <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 27h24"/><rect x="7" y="16" width="5" height="9"/><rect x="14" y="10" width="5" height="15"/><rect x="21" y="5" width="5" height="20"/></svg>
          <h3>UI/UX and prototyping</h3>
          <p>Clear screens and practical flows that help people complete everyday tasks.</p>
          <ul class="tags"><li>Responsive design</li><li>Forms</li><li>Accessibility</li></ul>
        </article>
      </div>
    </div>
  </section>

  <section class="block" id="skills" aria-labelledby="skills-title">
    <div class="wrap">
      <div class="head">
        <h2 id="skills-title">Technical skills</h2>
        <p>Tools I use to build websites and practical web applications.</p>
      </div>
      <div class="skills">
        <div class="skill">Laravel<span>Web application framework</span></div>
        <div class="skill">PHP<span>Backend development</span></div>
        <div class="skill">MySQL<span>Relational databases</span></div>
        <div class="skill">JavaScript<span>Interactive interfaces</span></div>
      </div>
    </div>
  </section>

  <section class="block" id="about" aria-labelledby="about-title">
    <div class="wrap about">
      <div class="text">
        <h2 id="about-title">About</h2>
        <p>I’m an IT student and web developer who enjoys turning everyday challenges into practical digital solutions.</p>
        <p>My projects include a tourism website, an animal bite system, EMS hardware, and a junior high school grading portal. I focus on clear interfaces, useful workflows, and organized information.</p>
      </div>
      <dl class="facts">
        <div><dt>Specialty</dt><dd>Web development</dd></div>
        <div><dt>Project focus</dt><dd>Systems and portals</dd></div>
        <div><dt>Tools</dt><dd>PHP, Laravel, JavaScript</dd></div>
      </dl>
    </div>
  </section>

  <x-awards-section :awards="$awards" />

  <x-contact-section />
</main>

<footer>
  <div class="wrap"><span>© <span id="copyright-year">{{ now()->year }}</span> Von Cedric P. Miranda</span><span>Web developer portfolio</span></div>
</footer>

<button class="back-to-top" type="button" aria-label="Back to top" title="Back to top">
  <span aria-hidden="true">↑</span>
</button>

<dialog id="dlg" aria-labelledby="dTitle">
  <button class="close" id="dClose" type="button" aria-label="Close project">✕</button>
  <div class="dlg">
    <div class="viewer">
      <div class="big" id="dStage"></div>
      <div class="thumbs" id="dThumbs" role="group" aria-label="Screenshots and videos"></div>
      <button class="btn viewer-toggle" id="dViewToggle" type="button" aria-pressed="false">Expand image</button>
    </div>
    <div class="info">
      <h3 id="dTitle"></h3>
      <div><h4>Category &amp; role</h4><p id="dRole"></p></div>
      <div><h4>The challenge</h4><p id="dProblem"></p></div>
      <div><h4>My contribution</h4><p id="dDid"></p></div>
      <div><h4>The outcome</h4><p id="dResult"></p></div>
      <div><h4 id="dToolsHeading">Project focus</h4><ul class="tags" id="dTools"></ul></div>
      <a class="btn live-link" id="dLiveLink" target="_blank" rel="noopener noreferrer" hidden>
        Visit live site <span aria-hidden="true">↗</span>
      </a>
      <div class="dlg-nav">
        <button class="btn" id="dPrev" type="button">← Previous project</button>
        <button class="btn" id="dNext" type="button">Next project →</button>
      </div>
    </div>
  </div>
</dialog>

<script>
    window.portfolioProjects = {{ Illuminate\Support\Js::from($projects) }};

    const projectDialog = document.querySelector('#dlg');
    const projectImageStage = document.querySelector('#dStage');
    const projectViewToggle = document.querySelector('#dViewToggle');

    function toggleProjectImageView() {
        const isExpanded = projectDialog.classList.toggle('image-expanded');

        projectViewToggle.setAttribute('aria-pressed', String(isExpanded));
        projectViewToggle.textContent = isExpanded ? 'Show project details' : 'Expand image';
        projectImageStage.querySelectorAll('img').forEach((image) => {
            image.setAttribute('aria-pressed', String(isExpanded));
        });
    }

    function makeProjectImagesKeyboardAccessible() {
        projectImageStage.querySelectorAll('img').forEach((image) => {
            image.tabIndex = 0;
            image.setAttribute('role', 'button');
            image.setAttribute('aria-label', 'Expand project image');
            image.setAttribute('aria-pressed', String(projectDialog.classList.contains('image-expanded')));
        });
    }

    new MutationObserver(makeProjectImagesKeyboardAccessible).observe(projectImageStage, {
        childList: true,
        subtree: true,
    });

    projectImageStage.addEventListener('click', (event) => {
        if (event.target.closest('img')) {
            toggleProjectImageView();
        }
    });

    projectImageStage.addEventListener('keydown', (event) => {
        if (!event.target.matches('img') || !['Enter', ' '].includes(event.key)) {
            return;
        }

        event.preventDefault();
        toggleProjectImageView();
    });

    projectViewToggle.addEventListener('click', toggleProjectImageView);
    projectDialog.addEventListener('close', () => {
        projectDialog.classList.remove('image-expanded');
        projectViewToggle.setAttribute('aria-pressed', 'false');
        projectViewToggle.textContent = 'Expand image';
    });
</script>

</body>
</html>
