@props(['name' => 'Von Cedric P. Miranda', 'role' => 'Web developer · IT student'])

<header class="bar">
    <div class="wrap">
        <a class="brand" href="#top" aria-label="{{ $name }} portfolio home">
            <span class="brand-mark" aria-hidden="true">&lt;/&gt;</span>
            <span class="brand-copy">
                <strong>{{ $name }}</strong>
                <small>{{ $role }}</small>
            </span>
        </a>
        <nav aria-label="Main">
            <a href="#projects">Projects</a>
            <a href="#services">Services</a>
            <a href="#skills">Skills</a>
            <a href="#about">About</a>
            <a href="#awards">Awards</a>
            <a class="cta" href="#contact">Contact me <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
