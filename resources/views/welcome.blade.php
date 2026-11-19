
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#020617">
  <meta name="description" content="Bahar Adem — Computer Engineering, software development, web interfaces and database systems.">
  <title>Bahar Adem | Computer Engineer & Developer</title>

  <style>
    :root {
      --bg: #070b16;
      --surface: #101a2d;
      --surface-light: #15233a;
      --text: #f1f5f9;
      --muted: #9baac0;
      --cyan: #22d3ee;
      --blue: #3b82f6;
      --border: rgba(148,163,184,.16);
      --max-width: 1120px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 90px;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: Inter, "Segoe UI", Arial, sans-serif;
      line-height: 1.7;
      overflow-x: hidden;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    button, input, textarea, select {
      font: inherit;
    }

    ::selection {
      background: var(--cyan);
      color: #020617;
    }

    .container {
      width: min(100% - 40px, var(--max-width));
      margin-inline: auto;
    }

    .gradient-text {
      background: linear-gradient(110deg, #22d3ee, #5eead4, #60a5fa);
      background-size: 200% auto;
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      animation: gradientMove 5s linear infinite;
    }

    @keyframes gradientMove {
      to { background-position: 200% center; }
    }

    /* ANIMATED BACKGROUND */

    .background-effects {
      position: fixed;
      inset: 0;
      z-index: -1;
      pointer-events: none;
      overflow: hidden;
    }

    .orb {
      position: absolute;
      width: 380px;
      height: 380px;
      border-radius: 50%;
      filter: blur(110px);
      opacity: .13;
      animation: floatOrb 12s ease-in-out infinite alternate;
    }

    .orb-one {
      background: #0891b2;
      top: 5%;
      left: -180px;
    }

    .orb-two {
      background: #4f46e5;
      right: -180px;
      bottom: 5%;
      animation-delay: -5s;
    }

    @keyframes floatOrb {
      from { transform: translate(0, 0) scale(1); }
      to { transform: translate(70px, 50px) scale(1.2); }
    }

    /* NAVIGATION */

    .site-nav {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(7, 11, 22, .88);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--border);
    }

    .nav-inner {
      min-height: 76px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .brand {
      font-size: 30px;
      font-weight: 900;
      letter-spacing: -2px;
    }

    .brand span {
      color: var(--cyan);
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 23px;
    }

    .nav-link {
      color: #cbd5e1;
      font-size: 14px;
      transition: color .3s;
    }

    .nav-link:hover {
      color: var(--cyan);
    }

    .nav-contact {
      padding: 10px 19px;
      border-radius: 10px;
      background: var(--cyan);
      color: #06111c;
      font-weight: 800;
      transition: .3s;
    }

    .nav-contact:hover {
      background: white;
      transform: translateY(-3px);
    }

    .menu-toggle {
      display: none;
      width: 44px;
      height: 44px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: white;
      border-radius: 10px;
      font-size: 23px;
      cursor: pointer;
    }

    /* HERO */

    .hero {
      min-height: 690px;
      padding: 100px 20px 110px;
      display: flex;
      align-items: center;
      text-align: center;
      position: relative;
      overflow: hidden;
      border-bottom: 1px solid var(--border);
    }

    .hero-content {
      max-width: 900px;
      margin: auto;
    }

    .profile-wrap {
      width: 155px;
      height: 155px;
      margin: 0 auto 32px;
      position: relative;
      animation: profileEnter 1s ease both;
    }

    .profile-wrap::before {
      content: "";
      position: absolute;
      inset: -6px;
      border-radius: 50%;
      background: conic-gradient(
        var(--cyan), #6366f1, #5eead4, var(--cyan)
      );
      animation: rotateBorder 6s linear infinite;
    }

    .profile-wrap::after {
      content: "";
      position: absolute;
      inset: -13px;
      border: 1px solid rgba(34,211,238,.25);
      border-radius: 50%;
      animation: pulseRing 3s ease-in-out infinite;
    }

    .profile-wrap img {
      position: relative;
      z-index: 1;
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
      border: 5px solid var(--bg);
      background: var(--surface);
    }

    @keyframes rotateBorder {
      to { transform: rotate(360deg); }
    }

    @keyframes pulseRing {
      50% { transform: scale(1.1); opacity: .3; }
    }

    @keyframes profileEnter {
      from { opacity: 0; transform: scale(.7); }
      to { opacity: 1; transform: scale(1); }
    }

    .eyebrow {
      color: var(--cyan);
      letter-spacing: 4px;
      text-transform: uppercase;
      font-size: 12px;
      font-weight: 800;
      margin-bottom: 18px;
    }

    .hero h1 {
      font-size: clamp(42px, 7vw, 78px);
      line-height: 1.13;
      font-weight: 900;
      letter-spacing: -3px;
      margin-bottom: 20px;
    }

    .hero h2 {
      color: #bae6fd;
      font-size: clamp(19px, 3vw, 27px);
      margin-bottom: 20px;
    }

    .hero-description {
      color: var(--muted);
      font-size: 17px;
      max-width: 730px;
      margin: 0 auto;
    }

    .hero-actions {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-top: 35px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      padding: 14px 25px;
      border-radius: 11px;
      font-weight: 800;
      transition: transform .3s, background .3s, box-shadow .3s;
    }

    .btn-primary {
      color: #06111c;
      background: var(--cyan);
      box-shadow: 0 8px 30px rgba(34,211,238,.16);
    }

    .btn-secondary {
      background: var(--surface);
      border: 1px solid var(--border);
    }

    .btn:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(34,211,238,.18);
    }

    .social-links {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 27px;
      margin-top: 32px;
    }

    .social-links a {
      font-size: 14px;
      color: #cbd5e1;
      transition: .3s;
    }

    .social-links a:hover {
      color: var(--cyan);
      transform: translateY(-3px);
    }

    /* GENERAL SECTIONS */

    .section {
      padding: 100px 0;
    }

    .section-alt {
      background: rgba(15, 23, 42, .55);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
    }

    .section-heading {
      text-align: center;
      margin-bottom: 48px;
    }

    .section-label {
      color: var(--cyan);
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 3px;
      margin-bottom: 12px;
    }

    .section-heading h2,
    .about-title {
      font-size: clamp(30px, 4vw, 43px);
      font-weight: 850;
      letter-spacing: -1.5px;
    }

    .section-heading > p:last-child {
      color: var(--muted);
      margin-top: 12px;
    }

    /* ABOUT */

    .glass-card {
      background: linear-gradient(
        145deg,
        rgba(21,35,58,.92),
        rgba(12,21,38,.92)
      );
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px;
      transition: transform .35s, border-color .35s, box-shadow .35s;
    }

    .glass-card:hover {
      transform: translateY(-7px);
      border-color: rgba(34,211,238,.45);
      box-shadow: 0 18px 50px rgba(0,0,0,.2);
    }

    .about-card p {
      color: var(--muted);
      margin-top: 17px;
    }

    .about-card .lead {
      color: #e2e8f0;
      font-size: 19px;
    }

    .text-link {
      display: inline-block;
      color: var(--cyan);
      margin-top: 22px;
      font-weight: 750;
    }

    .text-link:hover {
      color: white;
    }

    /* PROJECTS */

    .projects-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }

    .project-card {
      min-height: 260px;
      position: relative;
      overflow: hidden;
    }

    .project-number {
      color: var(--cyan);
      font-size: 12px;
      font-weight: 900;
      letter-spacing: 2px;
      margin-bottom: 18px;
    }

    .project-card h3 {
      font-size: 23px;
      margin-bottom: 15px;
    }

    .project-card p {
      color: var(--muted);
      font-size: 14px;
      margin-bottom: 24px;
    }

    .tags {
      display: flex;
      flex-wrap: wrap;
      gap: 9px;
    }

    .tag {
      font-size: 11px;
      padding: 6px 11px;
      border-radius: 30px;
      background: rgba(34,211,238,.09);
      color: #67e8f9;
      border: 1px solid rgba(34,211,238,.14);
    }

    .tag.green {
      color: #6ee7b7;
      background: rgba(16,185,129,.09);
      border-color: rgba(16,185,129,.16);
    }

    .tag.amber {
      color: #fcd34d;
      background: rgba(245,158,11,.09);
      border-color: rgba(245,158,11,.16);
    }

    /* SKILLS */

    .skills-list {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 13px;
    }

    .skill {
      padding: 13px 20px;
      border: 1px solid var(--border);
      border-radius: 12px;
      background: var(--surface);
      color: #dbeafe;
      transition: .3s;
    }

    .skill:hover {
      border-color: var(--cyan);
      color: var(--cyan);
      transform: translateY(-5px);
    }

    /* FOCUS AREAS */

    .focus-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 23px;
    }

    .focus-icon {
      width: 55px;
      height: 55px;
      display: grid;
      place-items: center;
      border-radius: 15px;
      background: rgba(34,211,238,.1);
      color: var(--cyan);
      font-size: 22px;
      font-weight: 900;
      margin-bottom: 23px;
    }

    .focus-card h3 {
      font-size: 20px;
      margin-bottom: 12px;
    }

    .focus-card p {
      color: var(--muted);
      font-size: 14px;
    }

    /* CONTACT */

    .contact-container {
      max-width: 850px;
    }

    .contact-links {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 22px;
      margin-bottom: 35px;
    }

    .contact-links a {
      color: var(--cyan);
      font-size: 14px;
      overflow-wrap: anywhere;
    }

    .contact-links a:hover {
      color: white;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      color: #cbd5e1;
      margin-bottom: 9px;
    }

    .field {
      width: 100%;
      padding: 14px 15px;
      border-radius: 10px;
      background: #080f1e;
      border: 1px solid #334155;
      color: white;
      outline: none;
      transition: border-color .3s, box-shadow .3s;
    }

    .field:focus {
      border-color: var(--cyan);
      box-shadow: 0 0 0 3px rgba(34,211,238,.1);
    }

    textarea.field {
      resize: vertical;
      min-height: 130px;
    }

    .submit-btn {
      width: 100%;
      border: 0;
      cursor: pointer;
      font-size: 15px;
    }

    .form-status {
      min-height: 25px;
      color: #67e8f9;
      font-size: 13px;
      margin-top: 12px;
    }

    .form-note {
      font-size: 11px;
      color: #8291a7;
      margin-top: 10px;
    }

    /* FOOTER */

    footer {
      padding: 30px 0;
      background: #050914;
      border-top: 1px solid var(--border);
    }

    .footer-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
    }

    .footer-inner p {
      color: #8291a7;
      font-size: 12px;
    }

    .back-top {
      color: var(--cyan);
      font-size: 13px;
    }

    /* SCROLL ANIMATIONS */

    .reveal {
      opacity: 0;
      transform: translateY(35px);
      transition: opacity .8s ease, transform .8s ease;
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .reveal-left {
      opacity: 0;
      transform: translateX(-35px);
      transition: opacity .8s ease, transform .8s ease;
    }

    .reveal-left.visible {
      opacity: 1;
      transform: translateX(0);
    }

    .reveal-right {
      opacity: 0;
      transform: translateX(35px);
      transition: opacity .8s ease, transform .8s ease;
    }

    .reveal-right.visible {
      opacity: 1;
      transform: translateX(0);
    }

    .delay-1 { transition-delay: .12s; }
    .delay-2 { transition-delay: .24s; }
    .delay-3 { transition-delay: .36s; }

    /* TOP SCROLL PROGRESS */

    .scroll-progress {
      position: fixed;
      z-index: 2000;
      top: 0;
      left: 0;
      height: 3px;
      width: 0;
      background: linear-gradient(90deg, var(--cyan), #6366f1);
    }

    /* RESPONSIVE */

    @media (max-width: 800px) {
      .menu-toggle {
        display: block;
      }

      .nav-links {
        display: none;
        position: absolute;
        top: 76px;
        left: 0;
        right: 0;
        padding: 18px 20px 24px;
        flex-direction: column;
        align-items: stretch;
        gap: 5px;
        background: rgba(7,11,22,.98);
        border-bottom: 1px solid var(--border);
      }

      .nav-links.is-open {
        display: flex;
        animation: menuEnter .3s ease both;
      }

      @keyframes menuEnter {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .nav-link {
        padding: 10px;
      }

      .nav-contact {
        text-align: center;
        margin-top: 8px;
      }

      .projects-grid {
        grid-template-columns: 1fr;
      }

      .focus-grid {
        grid-template-columns: 1fr;
      }

      .hero {
        min-height: auto;
        padding: 85px 20px;
      }
    }

    @media (max-width: 550px) {
      .section {
        padding: 75px 0;
      }

      .container {
        width: min(100% - 30px, var(--max-width));
      }

      .profile-wrap {
        width: 130px;
        height: 130px;
      }

      .hero h1 {
        letter-spacing: -2px;
      }

      .hero-description {
        font-size: 15px;
      }

      .hero-actions {
        flex-direction: column;
      }

      .btn {
        width: 100%;
      }

      .glass-card {
        padding: 24px;
      }

      .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
      }

      .footer-inner {
        flex-direction: column;
        text-align: center;
      }

      .social-links {
        gap: 18px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *,
      *::before,
      *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
      }

      .reveal,
      .reveal-left,
      .reveal-right {
        opacity: 1;
        transform: none;
      }
    }
  </style>
</head>

<body>

  <div class="scroll-progress" id="scrollProgress"></div>

  <div class="background-effects" aria-hidden="true">
    <div class="orb orb-one"></div>
    <div class="orb orb-two"></div>
  </div>

  <!-- NAVIGATION -->
  <nav class="site-nav" aria-label="Main navigation">
    <div class="container nav-inner">

      <a href="#home" class="brand" aria-label="Bahar Adem home">
        BA<span>.</span>
      </a>

      <button
        class="menu-toggle"
        id="menuButton"
        type="button"
        aria-label="Open menu"
        aria-expanded="false"
        aria-controls="navigationLinks"
      >☰</button>

      <div class="nav-links" id="navigationLinks">
        <a class="nav-link" href="#home">Home</a>
        <a class="nav-link" href="#about">About</a>
        <a class="nav-link" href="#projects">Projects</a>
        <a class="nav-link" href="#skills">Skills</a>
        <a class="nav-link" href="#services">Services</a>
        <a class="nav-contact" href="#contact">Contact Me</a>
      </div>

    </div>
  </nav>

  <main>

    <!-- HERO -->
    <header class="hero" id="home">
      <div class="hero-content">

        <div class="profile-wrap">
          <img
            src="images/profile.jpg"
            alt="Bahar Adem"
            width="155"
            height="155"
          >
        </div>

        <p class="eyebrow reveal">
          COMPUTER ENGINEERING · SOFTWARE DEVELOPMENT
        </p>

        <h1 class="reveal delay-1">
          Hi, I'm <span class="gradient-text">Bahar Adem</span>
        </h1>

        <h2 class="reveal delay-2">
          B.Sc. in
          <span class="gradient-text">Computer Engineering</span>
        </h2>

        <p class="hero-description reveal delay-3">
          I build practical web interfaces and explore software development,
          database systems, and digital solutions through my engineering work.
        </p>

        <div class="hero-actions reveal">
          <a href="#projects" class="btn btn-primary">
            Explore My Projects <span>↗</span>
          </a>

          <a href="#contact" class="btn btn-secondary">
            Contact Me <span>→</span>
          </a>
        </div>

        <div class="social-links reveal">
          <a href="https://github.com/YOUR_USERNAME"
             target="_blank" rel="noopener noreferrer">
            GitHub ↗
          </a>

          <a href="https://www.linkedin.com/in/YOUR_PROFILE/"
             target="_blank" rel="noopener noreferrer">
            LinkedIn ↗
          </a>

          <a href="https://t.me/YOUR_USERNAME"
             target="_blank" rel="noopener noreferrer">
            Telegram ↗
          </a>
        </div>

      </div>
    </header>

    <!-- ABOUT -->
    <section class="section" id="about">
      <div class="container">

        <div class="reveal">
          <p class="section-label">MY BACKGROUND</p>
          <h2 class="about-title">
            About <span class="gradient-text">Me</span>
          </h2>
        </div>

        <article class="glass-card about-card reveal delay-1">
          <p class="lead">
            I'm Bahar Adem, a Computer Engineer interested in web development,
            software development, database systems, and practical digital solutions.
          </p>

          <p>
            This portfolio presents my landing page and selected projects,
            including an Internship Management System, a Supermarket Management
            System, and a Garage Management System.
          </p>

          <a href="#contact" class="text-link">
            Let's connect →
          </a>
        </article>

      </div>
    </section>

    <!-- PROJECTS -->
    <section class="section section-alt" id="projects">
      <div class="container">

        <div class="section-heading reveal">
          <p class="section-label">SELECTED WORK</p>
          <h2>
            Featured <span class="gradient-text">Projects</span>
          </h2>
          <p>Selected software and management system projects.</p>
        </div>

        <div class="projects-grid">

          <article class="glass-card project-card reveal-left">
            <div class="project-number">PROJECT 01</div>

            <h3>Internship Management System</h3>

            <p>
              A system concept for organizing internship information and
              supporting coordination between students, internship placements,
              and supervisors.
            </p>

            <div class="tags">
              <span class="tag">Management System</span>
              <span class="tag">Database</span>
              <span class="tag">Software Development</span>
            </div>
          </article>

          <article class="glass-card project-card reveal-right">
            <div class="project-number" style="color:#6ee7b7">
              PROJECT 02
            </div>

            <h3>Supermarket Management System</h3>

            <p>
              A management application focused on supermarket operations,
              with an emphasis on organizing product information,
              inventory, and transactions.
            </p>

            <div class="tags">
              <span class="tag green">Inventory</span>
              <span class="tag green">Database Design</span>
              <span class="tag green">Management System</span>
            </div>
          </article>

          <article class="glass-card project-card reveal delay-1">
            <div class="project-number" style="color:#fbbf24">
              PROJECT 03
            </div>

            <h3>Garage Management System</h3>

            <p>
              A management system concept for organizing garage information,
              such as customer details, vehicle records, service requests,
              and repair status.
            </p>

            <div class="tags">
              <span class="tag amber">Vehicle Records</span>
              <span class="tag amber">Service Management</span>
              <span class="tag amber">Database</span>
            </div>
          </article>

        </div>
      </div>
    </section>

    <!-- SKILLS -->
    <section class="section" id="skills">
      <div class="container">

        <div class="section-heading reveal">
          <p class="section-label">MY TOOLKIT</p>
          <h2>
            Technical <span class="gradient-text">Skills</span>
          </h2>
          <p>
            Technologies and engineering concepts relevant to my work.
          </p>
        </div>

        <div class="skills-list">
          <span class="skill reveal">PHP & Laravel</span>
          <span class="skill reveal delay-1">C++ & Data Structures</span>
          <span class="skill reveal delay-2">MySQL & Database Normalization</span>
          <span class="skill reveal">RESTful APIs</span>
          <span class="skill reveal delay-1">Node.js & Express</span>
          <span class="skill reveal delay-2">Git & Version Control</span>
          <span class="skill reveal">HTML, CSS & JavaScript</span>
        </div>

      </div>
    </section>

    <!-- SERVICES / AREAS OF FOCUS -->
    <section class="section section-alt" id="services">
      <div class="container">

        <div class="section-heading reveal">
          <p class="section-label">WHAT I'M INTERESTED IN</p>
          <h2>
            Areas of <span class="gradient-text">Focus</span>
          </h2>
          <p>Areas related to my current skills and interests.</p>
        </div>

        <div class="focus-grid">

          <article class="glass-card focus-card reveal-left">
            <div class="focus-icon">&lt;/&gt;</div>

            <h3>Web Development</h3>

            <p>
              Building responsive web pages using HTML, CSS, JavaScript,
              and related web technologies.
            </p>
          </article>

          <article class="glass-card focus-card reveal">
            <div class="focus-icon">DB</div>

            <h3>Database Systems</h3>

            <p>
              Exploring database structure, data organization,
              and information management.
            </p>
          </article>

          <article class="glass-card focus-card reveal-right">
            <div class="focus-icon">{ }</div>

            <h3>Software Development</h3>

            <p>
              Developing and improving software solutions through
              programming and engineering principles.
            </p>
          </article>

        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section class="section" id="contact">
      <div class="container contact-container">

        <div class="section-heading reveal">
          <p class="section-label">GET IN TOUCH</p>
          <h2>
            Let's <span class="gradient-text">Connect</span>
          </h2>
          <p>
            Have a question or want to discuss an idea? Contact me by email.
          </p>
        </div>

        <div class="glass-card reveal">

          <div class="contact-links">
            <a href="mailto:beharaden51@gmail.com">
              beharaden51@gmail.com
            </a>

            <a href="https://github.com/YOUR_USERNAME"
               target="_blank" rel="noopener noreferrer">
              GitHub
            </a>

            <a href="https://www.linkedin.com/in/YOUR_PROFILE/"
               target="_blank" rel="noopener noreferrer">
              LinkedIn
            </a>
          </div>

          <form id="contactForm">

            <div class="form-grid">

              <div class="form-group">
                <label for="customerName">Your name</label>
                <input
                  class="field"
                  id="customerName"
                  name="name"
                  type="text"
                  maxlength="100"
                  autocomplete="name"
                  required
                >
              </div>

              <div class="form-group">
                <label for="customerEmail">Your email</label>
                <input
                  class="field"
                  id="customerEmail"
                  name="email"
                  type="email"
                  maxlength="254"
                  autocomplete="email"
                  required
                >
              </div>

            </div>

            <div class="form-group">
              <label for="serviceSelect">Topic</label>

              <select class="field" id="serviceSelect" name="service" required>
                <option value="">Choose a topic</option>
                <option value="Portfolio inquiry">Portfolio inquiry</option>
                <option value="Web development">Web development</option>
                <option value="Software development">Software development</option>
                <option value="Other question">Other question</option>
              </select>
            </div>

            <div class="form-group">
              <label for="projectMessage">Your message</label>

              <textarea
                class="field"
                id="projectMessage"
                name="message"
                rows="5"
                maxlength="5000"
                placeholder="Write your message here..."
                required
              ></textarea>
            </div>

            <button type="submit" class="btn btn-primary submit-btn">
              Prepare Email Inquiry →
            </button>

            <p id="formStatus" class="form-status"
               role="status" aria-live="polite"></p>

            <p class="form-note">
              This form opens your email application with the message prepared.
              It does not send or store messages directly.
            </p>

          </form>
        </div>
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer>
    <div class="container footer-inner">

      <a href="#home" class="brand">
        BA<span>.</span>
      </a>

      <p>
        © <span id="year"></span> Bahar Adem. All rights reserved.
      </p>

      <a href="#home" class="back-top">
        Back to top ↑
      </a>

    </div>
  </footer>

  <script>
    // Mobile navigation
    const menuButton = document.getElementById("menuButton");
    const navigation = document.getElementById("navigationLinks");

    function closeMenu() {
      navigation.classList.remove("is-open");
      menuButton.setAttribute("aria-expanded", "false");
      menuButton.setAttribute("aria-label", "Open menu");
      menuButton.textContent = "☰";
    }

    menuButton.addEventListener("click", () => {
      const isOpen = navigation.classList.toggle("is-open");

      menuButton.setAttribute("aria-expanded", String(isOpen));
      menuButton.setAttribute(
        "aria-label",
        isOpen ? "Close menu" : "Open menu"
      );

      menuButton.textContent = isOpen ? "✕" : "☰";
    });

    navigation.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", closeMenu);
    });

    window.addEventListener("resize", () => {
      if (window.innerWidth > 800) closeMenu();
    });

    // Reveal elements when they enter the viewport
    const revealElements = document.querySelectorAll(
      ".reveal, .reveal-left, .reveal-right"
    );

    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            obs.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.12,
        rootMargin: "0px 0px -35px 0px"
      });

      revealElements.forEach(element => observer.observe(element));
    } else {
      revealElements.forEach(element => element.classList.add("visible"));
    }

    // Footer year
    document.getElementById("year").textContent =
      new Date().getFullYear();

    // Scroll progress indicator
    const progressBar = document.getElementById("scrollProgress");

    function updateProgress() {
      const scrollable =
        document.documentElement.scrollHeight - window.innerHeight;

      const progress = scrollable > 0
        ? (window.scrollY / scrollable) * 100
        : 0;

      progressBar.style.width = progress + "%";
    }

    window.addEventListener("scroll", updateProgress, { passive: true });
    updateProgress();

    // Contact form: prepare an email draft
    document.getElementById("contactForm").addEventListener("submit", event => {
      event.preventDefault();

      const name = document.getElementById("customerName").value.trim();
      const email = document.getElementById("customerEmail").value.trim();
      const topic = document.getElementById("serviceSelect").value;
      const message = document.getElementById("projectMessage").value.trim();
      const status = document.getElementById("formStatus");

      if (!name || !email || !topic || !message) {
        status.textContent = "Please complete all fields.";
        return;
      }

      const subject = encodeURIComponent("Portfolio inquiry: " + topic);

      const body = encodeURIComponent(
        "Name: " + name + "\n" +
        "Reply email: " + email + "\n" +
        "Topic: " + topic + "\n\n" +
        "Message:\n" + message
      );

      status.textContent =
        "Your email application should open. Review the draft and send it from there.";

      window.location.href =
        "mailto:beharaden51@gmail.com?subject=" +
        subject + "&body=" + body;
    });
  </script>

</body>
</html>
