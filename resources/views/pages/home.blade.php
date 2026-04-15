@extends('layouts.app')

@section('content')
    <header class="site-header">
        <div class="container nav">
            <a href="#hero" class="brand">Elizah Co.</a>

            <nav class="nav-links">
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#portfolio">Projects</a>
                <a href="#reviews">Reviews</a>
                <a href="#contact">Contact</a>
            </nav>

            <a href="#contact" class="btn btn-nav">Let’s Talk</a>
        </div>
    </header>

    <main class="page-shell">
        <section id="hero" class="section hero-section">
            <div class="container hero-grid">
                <div class="hero-card hero-main card card-dark">
                    <p class="eyebrow">Web Design & Development</p>
                    <h1>Websites that help businesses look premium, credible, and ready to grow.</h1>
                    <p class="hero-text">
                        I design and build modern websites for businesses that want a polished online presence,
                        stronger trust, and more enquiries from the right clients.
                    </p>

                    <div class="hero-actions">
                        <a href="#contact" class="btn">Start a Project</a>
                        <a href="#portfolio" class="btn btn-ghost">See My Work</a>
                    </div>

                    <div class="hero-meta">
                        <span>Modern design</span>
                        <span>Business-focused</span>
                        <span>Clean development</span>
                    </div>
                </div>

                <div class="hero-side">
                    <div class="card card-image hero-media-card">
                        <div class="image-panel image-panel-main">
                            <div class="media-bg"></div>
                            <div class="media-overlay"></div>

                            <div class="image-overlay">
                                <span class="floating-badge">Available for Projects</span>
                            </div>

                            <div class="media-caption">
                                <span>Design + Development</span>
                                <span>Business-focused websites</span>
                            </div>
                        </div>
                    </div>

                    <div class="card accent-card">
                        <p class="mini-label">Why clients hire me</p>
                        <h3>I combine design taste with practical development.</h3>
                        <p>
                            Clean visuals, clear structure, and polished builds that help businesses
                            look trustworthy and ready for serious clients.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="section">
            <div class="container split-grid">
                <div class="card profile-card">
                    <div class="profile-photo">
                        <span>YN</span>
                    </div>
                    <div>
                        <p class="mini-label">About Me</p>
                        <h2>I build clean, modern websites with real business value.</h2>
                        <p class="section-copy">
                            I help businesses present themselves professionally online through modern design,
                            strong structure, and polished front-end development. Whether you need a portfolio,
                            landing page, business website, or redesign, I focus on making the final result
                            feel credible, refined, and effective.
                        </p>
                    </div>
                </div>

                <div class="stack-cards">
                    <div class="card info-card">
                        <p class="mini-label">What I do</p>
                        <ul class="feature-list">
                            <li>Business websites</li>
                            <li>Landing pages</li>
                            <li>Portfolio websites</li>
                            <li>Redesigns</li>
                            <li>Responsive front-end builds</li>
                        </ul>
                    </div>

                    <div class="card info-card">
                        <p class="mini-label">My focus</p>
                        <ul class="feature-list">
                            <li>Professional visual style</li>
                            <li>Clear messaging</li>
                            <li>Trust-building layout</li>
                            <li>Conversion-minded sections</li>
                            <li>Simple and maintainable code</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="section">
            <div class="container">
                <div class="section-head">
                    <p class="mini-label">Services</p>
                    <h2>What I can help you with</h2>
                    <p class="section-copy narrow-text">
                        I keep the offer focused so potential clients understand quickly what they can hire me for.
                    </p>
                </div>

                <div class="services-grid">
                    <article class="card service-card">
                        <div class="service-icon">01</div>
                        <h3>Website Design</h3>
                        <p>
                            Clean, modern interfaces designed to reflect your brand and make a strong first impression.
                        </p>
                        <a href="#contact" class="text-link">Enquire now</a>
                    </article>

                    <article class="card service-card">
                        <div class="service-icon">02</div>
                        <h3>Website Development</h3>
                        <p>
                            Responsive, polished front-end and Laravel-based website builds with clean structure.
                        </p>
                        <a href="#contact" class="text-link">Start a project</a>
                    </article>

                    <article class="card service-card">
                        <div class="service-icon">03</div>
                        <h3>Landing Pages & Redesigns</h3>
                        <p>
                            Focused pages and visual refreshes built to improve trust, clarity, and conversion.
                        </p>
                        <a href="#contact" class="text-link">Discuss your idea</a>
                    </article>
                </div>
            </div>
        </section>

        <section id="portfolio" class="section">
            <div class="container">
                <div class="section-head">
                    <p class="mini-label">Featured Work</p>
                    <h2>Selected projects and reference work</h2>
                    <p class="section-copy narrow-text">
                        This section should help visitors quickly understand the quality and style of work you can deliver.
                    </p>
                </div>

                <div class="projects-grid">
                    <article class="card project-large">
                        <div class="project-visual fruit-project">
                            <span class="project-tag">Reference Project</span>
                        </div>
                        <div class="project-content">
                            <h3>Fruit Export Website</h3>
                            <p>
                                A professional business website built to showcase export products clearly,
                                support trust with buyers, and make the company look polished and reliable online.
                            </p>

                            <ul class="project-points">
                                <li>Clear product presentation</li>
                                <li>Professional business image</li>
                                <li>Responsive layout</li>
                                <li>Structured for enquiries</li>
                            </ul>

                            <div class="project-actions">
                                <a href="#" class="btn btn-small">View Project</a>
                            </div>
                        </div>
                    </article>

                    <article class="card project-small">
                        <p class="mini-label">Sample Concept</p>
                        <h3>Premium Service Business Landing Page</h3>
                        <p>
                            A landing page concept designed around strong hierarchy, service clarity,
                            and trust-building visual presentation.
                        </p>
                    </article>

                    <article class="card project-small">
                        <p class="mini-label">Sample Concept</p>
                        <h3>Personal Brand Portfolio Site</h3>
                        <p>
                            A sleek one-page website for a solo service provider focused on credibility,
                            style, and lead generation.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="reviews" class="section">
            <div class="container">
                <div class="section-head">
                    <p class="mini-label">Client Reviews</p>
                    <h2>Approved reviews only</h2>
                    <p class="section-copy narrow-text">
                        This section is designed to show only controlled and approved client feedback.
                    </p>
                </div>

                <div class="reviews-grid">
                    <article class="card review-card">
                        <div class="stars">★★★★★</div>
                        <p>
                            Very professional to work with, easy communication, and the final website looked clean and trustworthy.
                        </p>
                        <span class="reviewer">Approved Client Review</span>
                    </article>

                    <article class="card review-card">
                        <div class="stars">★★★★★</div>
                        <p>
                            The structure and design felt far more polished than what we had before. Very happy with the result.
                        </p>
                        <span class="reviewer">Approved Client Review</span>
                    </article>

                    <article class="card review-card review-invite-card">
                        <p class="mini-label">Private review system</p>
                        <h3>Invite-only reviews</h3>
                        <p>
                            Reviews are submitted privately through client invite links and approved before they appear publicly.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="contact" class="section">
            <div class="container contact-grid">
                <div class="contact-copy-block">
                    <p class="mini-label">Contact / Referral</p>
                    <h2>Need a website, redesign, or want to refer someone?</h2>
                    <p class="section-copy">
                        Send a message below. This form supports both direct project enquiries and referrals.
                    </p>

                    <div class="contact-points">
                        <div class="point-card">
                            <strong>Project enquiry</strong>
                            <span>For your own website or redesign</span>
                        </div>
                        <div class="point-card">
                            <strong>Referral</strong>
                            <span>For someone you know who needs a website</span>
                        </div>
                    </div>
                </div>

                <div class="card form-card">
                    @if (session('success'))
                        <div class="alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert-error">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
                        @csrf

                        <div class="form-row">
                            <div class="field">
                                <label for="type">I want to</label>
                                <select name="type" id="type" required>
                                    <option value="project" {{ old('type') === 'project' ? 'selected' : '' }}>Start a project</option>
                                    <option value="referral" {{ old('type') === 'referral' ? 'selected' : '' }}>Refer someone</option>
                                </select>
                            </div>

                            <div class="field">
                                <label for="budget">Budget range</label>
                                <select name="budget" id="budget">
                                    <option value="">Select</option>
                                    <option value="under-1000" {{ old('budget') === 'under-1000' ? 'selected' : '' }}>Under €1,000</option>
                                    <option value="1000-3000" {{ old('budget') === '1000-3000' ? 'selected' : '' }}>€1,000 - €3,000</option>
                                    <option value="3000-plus" {{ old('budget') === '3000-plus' ? 'selected' : '' }}>€3,000+</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="name">Your name</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                            </div>

                            <div class="field">
                                <label for="email">Your email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="company">Company / business</label>
                                <input type="text" name="company" id="company" value="{{ old('company') }}">
                            </div>

                            <div class="field">
                                <label for="referral_name">Referral name</label>
                                <input type="text" name="referral_name" id="referral_name" value="{{ old('referral_name') }}">
                            </div>
                        </div>

                        <div class="field">
                            <label for="message">Tell me about the project or referral</label>
                            <textarea name="message" id="message" rows="6" required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn form-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

        <footer class="site-footer">
            <div class="container footer-box card card-dark">
                <div>
                    <a href="#hero" class="brand footer-brand">Elizah Co.</a>
                    <p class="footer-copy">
                        Modern web design and development for businesses that want to look more professional online.
                    </p>
                </div>

                <div class="footer-links">
                    <a href="#about">About</a>
                    <a href="#services">Services</a>
                    <a href="#portfolio">Projects</a>
                    <a href="#reviews">Reviews</a>
                    <a href="#contact">Contact</a>
                </div>
            </div>
        </footer>
    </main>
@endsection
