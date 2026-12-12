<?php
$pageTitle = 'Akahalu | Digital Solutions, Software & Technology';
require dirname(__DIR__) . '/layouts/header.php';
?>
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand brand-mark" href="#top">Alphadev<span>.</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link active" href="#top">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#work">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch colour theme" title="Switch theme">
                        <span data-theme-icon>☾</span>
                    </button>
                    <a class="btn btn-primary rounded-pill px-4" href="#contact">Let's talk <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </div>
    </nav>
</header>

<main id="top">
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <div class="eyebrow"><span class="status-dot"></span> SOFTWARE DEVELOPER · DIGITAL SOLUTIONS</div>
                    <h1 class="hero-title mt-4">Building useful<br>technology for a<br><span>better tomorrow.</span></h1>
                    <p class="hero-copy mt-4">I'm Akahalu Chinonso Vitalis — a software developer and telecom engineer turning ideas into practical, reliable digital experiences.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="#work" class="btn btn-primary btn-lg rounded-pill px-4">Explore my work <span aria-hidden="true">↗</span></a>
                        <a href="#about" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Get to know me</a>
                    </div>
                    <div class="hero-proof d-flex flex-wrap gap-4 mt-5">
                        <div><strong>5+</strong><span>Years of experience</span></div>
                        <div><strong>Web + Mobile</strong><span>Product development</span></div>
                        <div><strong>End-to-end</strong><span>Problem solving</span></div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-visual">
                        <div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
                        <div class="visual-core"><span class="core-monogram">A<span>.</span></span><small>IDEAS INTO IMPACT</small></div>
                        <div class="floating-chip chip-code"><span>⌘</span> Clean code</div>
                        <div class="floating-chip chip-mobile"><span>▣</span> Mobile first</div>
                        <div class="floating-chip chip-creative"><span>✳</span> Built with purpose</div>
                        <div class="visual-caption">DESIGN · ENGINEERING · INNOVATION</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="trust-strip">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <span>TECHNOLOGIES I WORK WITH</span>
            <div class="tech-list"><b>PHP</b><b>Java</b><b>Python</b><b>Kotlin</b><b>JavaScript</b><b>React</b><b>MySQL</b></div>
        </div>
    </section>

    <section class="section-space" id="about">
        <div class="container">
            <div class="row gy-4 align-items-end">
                <div class="col-lg-5"><div class="section-kicker">01 / ABOUT</div><h2 class="section-title">Technology with<br><span>purpose.</span></h2></div>
                <div class="col-lg-6 offset-lg-1"><p class="section-lead">I bring software development and telecommunications together to create solutions that are useful, accessible and built to grow.</p><p class="text-secondary mb-0">My approach is grounded in curiosity, continuous learning and a belief that good technology should solve real problems — not simply look impressive.</p></div>
            </div>
            <div class="about-note mt-5"><div class="note-symbol">✳</div><div><strong>My philosophy</strong><p class="mb-0">Understand the problem. Design with intention. Build with care. Improve continuously.</p></div></div>
        </div>
    </section>

    <section class="section-space section-muted" id="services">
        <div class="container">
            <div class="section-kicker">02 / WHAT I DO</div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5"><h2 class="section-title mb-0">Services built around<br><span>your next step.</span></h2><p class="text-secondary mb-1 service-intro">Flexible technology services for people, teams and growing businesses.</p></div>
            <div class="row g-3">
                <?php foreach ($services as $index => $service): ?>
                <div class="col-md-6 col-xl-3">
                    <article class="service-card h-100">
                        <div class="service-icon"><?= e($service['icon']) ?></div>
                        <span class="card-number">0<?= $index + 1 ?></span>
                        <h3><?= e($service['title']) ?></h3>
                        <p><?= e($service['text']) ?></p>
                        <a href="#contact" class="text-link">Discuss a project <span>↗</span></a>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-space" id="work">
        <div class="container">
            <div class="section-kicker">03 / SELECTED WORK</div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5"><h2 class="section-title mb-0">Ideas turned into<br><span>real experiences.</span></h2><a href="#contact" class="text-link">Have a project in mind? ↗</a></div>
            <div class="row g-4">
                <?php foreach ($projects as $project): ?>
                <div class="col-lg-4">
                    <article class="project-card h-100">
                        <div class="project-art art-<?= e($project['number']) ?>"><span class="project-art-label"><?= e($project['category']) ?></span><div class="project-art-mark"><?= e(strtoupper(substr($project['title'], 0, 1))) ?><span>.</span></div><span class="project-art-index"><?= e($project['number']) ?></span></div>
                        <div class="project-content"><div class="d-flex justify-content-between align-items-center"><span class="project-category"><?= e($project['category']) ?></span><span class="project-arrow">↗</span></div><h3><?= e($project['title']) ?></h3><p><?= e($project['description']) ?></p><div class="d-flex flex-wrap gap-2"><?php foreach ($project['tags'] as $tag): ?><span class="tech-tag"><?= e($tag) ?></span><?php endforeach; ?></div></div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta-section" id="contact">
        <div class="container">
            <div class="cta-panel">
                <div class="section-kicker">04 / LET'S BUILD SOMETHING</div>
                <div class="row align-items-end gy-4"><div class="col-lg-8"><h2>Have an idea?<br><span>Let's make it happen.</span></h2><p class="mb-0">Tell me what you're working on. Let's explore how technology can move it forward.</p></div><div class="col-lg-4 text-lg-end"><a class="btn btn-light btn-lg rounded-pill px-4" href="mailto:cakahal@gmail.com">Start a conversation ↗</a></div></div>
            </div>
        </div>
    </section>
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
