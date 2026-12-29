@extends('layouts.frontend_layouts.app')
@section('title')
Damietta IP Portal
@endsection

@section('body')
@php
    $user = auth()->user();
    $submitUrl = ($user && $user->role === 'student' && \Illuminate\Support\Facades\Route::has('student.dashboard.projects.create'))
        ? route('student.dashboard.projects.create')
        : route('login');
@endphp

<script>
    document.documentElement.classList.add('ip-js', 'ip-locked');
    setTimeout(function () {
        if (!window.__ipReady) {
            document.documentElement.classList.add('ip-no3d');
            document.documentElement.classList.remove('ip-locked');
            window.dispatchEvent(new Event('ip-classic'));
        }
    }, 7000);
</script>

<!-- Walk-through: one hall per stage of the journey (shown when 3D works; the normal page below is the fallback) -->
<div class="ip-world" id="ip-world">
    <canvas id="ip-canvas" aria-hidden="true"></canvas>
    <div class="ip-vig" aria-hidden="true"></div>

    {{-- Hall 1: welcome --}}
    <section class="ip-stn ip-stn--left" data-label="Welcome" data-type="chain" data-look="left" data-anchor="home">
        <div class="ip-copy">
            <p class="ip-eyebrow rv">Damietta IP Portal</p>
            <h1 class="ip-title" data-split>Secure Your Intellectual Work on the Blockchain</h1>
            <p class="ip-lead rv">A University Platform for Recording and Verifying Graduation Projects and Research with Blockchain Technology.</p>
            <ul class="ip-chips rv">
                <li>3 review stages</li>
                <li>SHA-256 fingerprint</li>
                <li>Blockchain record</li>
            </ul>
            <div class="ip-actions rv">
                <a href="{{ $submitUrl }}" class="ip-btn">Submit now</a>
                <a href="{{ route('home') }}#process" class="ip-btn ip-btn--ghost">See how it works</a>
            </div>
        </div>
    </section>

    {{-- Hall 2: submit --}}
    <section class="ip-stn ip-stn--left" data-label="Submit" data-type="docs" data-look="left" data-anchor="process">
        <div class="ip-copy">
            <p class="ip-step rv">Step <b>01</b></p>
            <h2 class="ip-title ip-title--sm rv">Submit your work</h2>
            <p class="ip-lead rv">Upload your research and its documents. The system creates a unique digital fingerprint (hash) of your work, so any later change can be detected.</p>
            <ul class="ip-ticks rv">
                <li>Main research file</li>
                <li>Registration form</li>
                <li>Supporting documents</li>
                <li>Ethics document, when required</li>
            </ul>
        </div>
    </section>

    {{-- Hall 3: Executive Office --}}
    <section class="ip-stn ip-stn--left" data-label="Executive Office" data-type="gate" data-look="left" data-anchor="executive">
        <div class="ip-copy">
            <p class="ip-step rv">Step <b>02</b></p>
            <h2 class="ip-title ip-title--sm rv">Executive Office</h2>
            <p class="ip-lead rv">The first review. The Executive Office checks your submission and its documents, then accepts it or asks you to revise it.</p>
            <ul class="ip-chips rv"><li>Accept</li><li>Request revision</li></ul>
        </div>
    </section>

    {{-- Hall 4: Ethics Committee --}}
    <section class="ip-stn ip-stn--left" data-label="Ethics Committee" data-type="scales" data-look="left" data-anchor="ethics">
        <div class="ip-copy">
            <p class="ip-step rv">Step <b>03</b></p>
            <h2 class="ip-title ip-title--sm rv">Ethics Committee</h2>
            <p class="ip-lead rv">The ethics committee reviews your research and its ethics documents, and records its decision together with its notes.</p>
            <ul class="ip-chips rv"><li>Approve</li><li>Reject</li><li>Notes</li></ul>
        </div>
    </section>

    {{-- Hall 5: IP Committee --}}
    <section class="ip-stn ip-stn--left" data-label="IP Committee" data-type="round" data-look="left" data-anchor="committee">
        <div class="ip-copy">
            <p class="ip-step rv">Step <b>04</b></p>
            <h2 class="ip-title ip-title--sm rv">Intellectual Property Committee</h2>
            <p class="ip-lead rv">Committee members vote on the research and leave their comments. The votes lead to the final decision: approved or rejected.</p>
            <ul class="ip-chips rv"><li>Member votes</li><li>Comments</li><li>Final decision</li></ul>
        </div>
    </section>

    {{-- Hall 6: blockchain --}}
    <section class="ip-stn ip-stn--left" data-label="Blockchain record" data-type="ledger" data-look="left" data-anchor="blockchain">
        <div class="ip-copy">
            <p class="ip-step rv">Step <b>05</b></p>
            <h2 class="ip-title ip-title--sm rv">Recorded on the blockchain</h2>
            <p class="ip-lead rv">Every key step is written to the blockchain as a transaction that cannot be changed: the upload, the votes and the final decision.</p>
            <ul class="ip-chips rv"><li>Upload</li><li>Vote</li><li>Decision</li></ul>
        </div>
    </section>

    {{-- Hall 7: certificate --}}
    <section class="ip-stn ip-stn--left" data-label="Certificate" data-type="cert" data-look="left" data-anchor="certificate">
        <div class="ip-copy">
            <p class="ip-step rv">Step <b>06</b></p>
            <h2 class="ip-title ip-title--sm rv">Get certified</h2>
            <p class="ip-lead rv">Approved work receives a tamper-proof digital certificate, tied to the fingerprint of your research. Share it with confidence.</p>
        </div>
    </section>

    {{-- Hall 8: why --}}
    <section class="ip-stn ip-stn--wide" data-label="Why it matters" data-type="network" data-anchor="features">
        <div class="ip-wide">
            <h2 class="ip-h2 rv">Why it matters</h2>
            <div class="ip-cards ip-cards--4" data-scroll>
                <div class="ip-card rv"><i class="fas fa-shield-alt"></i><h4>Blockchain-Based Certification</h4></div>
                <div class="ip-card rv"><i class="fas fa-file-signature"></i><h4>Tamper-Proof Digital Fingerprint</h4></div>
                <div class="ip-card rv"><i class="fas fa-database"></i><h4>Decentralized, Transparent Record</h4></div>
                <div class="ip-card rv"><i class="fas fa-clock"></i><h4>Easy Access to Document History</h4></div>
            </div>
        </div>
    </section>

    {{-- Last hall: join --}}
    <section class="ip-stn ip-stn--left" data-label="Join" data-type="none" data-look="left" data-anchor="join">
        <div class="ip-copy">
            <h2 class="ip-title ip-title--sm rv">Ready to protect your work?</h2>
            <p class="ip-lead rv">Create an account, submit your research and follow it through every stage.</p>
            <div class="ip-actions rv">
                @guest
                    <a href="{{ route('register') }}" class="ip-btn">Register</a>
                    <a href="{{ route('login') }}" class="ip-btn ip-btn--ghost">Login</a>
                @endguest
                @auth
                    <a href="{{ $submitUrl }}" class="ip-btn">Submit now</a>
                @endauth
            </div>
        </div>
    </section>

    <nav class="ip-rail" id="ip-rail" aria-label="Halls"></nav>
    <div class="ip-hud">
        <button type="button" id="ip-prev" class="ip-hud__btn" aria-label="Previous hall"><i class="fas fa-chevron-up"></i></button>
        <span id="ip-count">01 / 01</span>
        <button type="button" id="ip-next" class="ip-hud__btn" aria-label="Next hall"><i class="fas fa-chevron-down"></i></button>
    </div>
    <p class="ip-hint" id="ip-hint">Scroll, swipe or use the arrow keys to walk through the journey</p>
</div>

<!-- Normal page: shown only when the walk-through is not available -->
<div class="ip-classic">

     <!-- Hero Section -->
    <section class="hero">
        <div class="hero-pattern"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text fade-in-up">
                    <h1 class="hero-title">Secure Your Intellectual Work on the Blockchain </h1>
                    <p class="hero-subtitle">A University Platform for Recording Verifying Graduation Projects & Research with Blockchain Technology</p>
                    <button class="btn btn-hero">Submit Now</button>
                </div>
                
                <!-- Mobile mockup -->
                <div class="hero-mockup fade-in-up delay-600">
                    <div class="phone">
                        <div class="phone-screen">
                            <div class="phone-header">
                                <div class="phone-logo">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <span class="phone-title">Damietta IP Portal</span>
                            </div>
                            <div class="phone-content">
                                <h2>Secure Your Intellectual Work on the Blockchain</h2>
                                <p>A University Platform for Recording and Verifying Graduation Projects Research with Blockchain Technology</p>
                                <button class="btn btn-small">Submit Now</button>
                            </div>
                            <div class="phone-features">
                                <div class="phone-feature">
                                    <div class="phone-feature-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div class="phone-feature-text">Blockchain-Based Certification</div>
                                </div>
                                <div class="phone-feature">
                                    <div class="phone-feature-icon">
                                        <i class="fas fa-file-check"></i>
                                    </div>
                                    <div class="phone-feature-text">Tamper-Proof Digital Fingerprint</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- University Community Slider Section -->
    <section class="slider-section">
        <div class="container">
            <div class="section-header fade-in-on-scroll">
                <h2>Our University Community</h2>
                <p>Empowering students and faculty with cutting-edge blockchain technology for intellectual property protection</p>
            </div>

            <div class="slider-container fade-in-on-scroll delay-300">
                <div class="slider">
                    <div class="slide active">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&h=600&fit=crop&crop=faces" alt="Students Collaborating">
                        <div class="slide-overlay">
                            <div class="slide-content">
                                <h3>Students Collaborating on Research Projects</h3>
                                <p>University students working together on innovative blockchain research</p>
                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&h=600&fit=crop&crop=faces" alt="Programming Future">
                        <div class="slide-overlay">
                            <div class="slide-content">
                                <h3>Programming the Future</h3>
                                <p>Computer science students developing secure IP protection solutions</p>
                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&h=600&fit=crop&crop=faces" alt="Expert Faculty">
                        <div class="slide-overlay">
                            <div class="slide-content">
                                <h3>Expert Faculty Guidance</h3>
                                <p>Experienced professors leading blockchain technology research</p>
                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=800&h=600&fit=crop&crop=faces" alt="Innovation Research">
                        <div class="slide-overlay">
                            <div class="slide-content">
                                <h3>Innovation in Academic Research</h3>
                                <p>Faculty members pioneering intellectual property protection methods</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation arrows -->
                <button class="slider-btn slider-prev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-btn slider-next">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <!-- Dots indicator -->
                <div class="slider-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                    <span class="dot" data-slide="3"></span>
                </div>

                <!-- Auto-play control -->
                <div class="auto-play-control">
                    <button class="auto-play-btn active">Auto-playing</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section fade-in-on-scroll">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item count-up">
                    <div class="stat-number" data-target="1200">0</div>
                    <div class="stat-label">Projects Protected</div>
                </div>
                <div class="stat-item count-up delay-200">
                    <div class="stat-number" data-target="45">0</div>
                    <div class="stat-label">University Partners</div>
                </div>
                <div class="stat-item count-up delay-400">
                    <div class="stat-number" data-target="8500">0</div>
                    <div class="stat-label">Students Served</div>
                </div>
                <div class="stat-item count-up delay-600">
                    <div class="stat-number" data-target="99.9">0</div>
                    <div class="stat-label">Security Rate</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Blockchain-Based Certification</h3>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-check"></i>
                    </div>
                    <h3>Tamper-Proof Digital Fingerprint</h3>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>Decentralized, Transparent Record</h3>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Easy Access to Document History</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="process-section fade-in-on-scroll">
        <div class="container">
            <div class="section-header">
                <h2>How It Works</h2>
                <p>Simple steps to protect your intellectual property with blockchain technology</p>
            </div>

            <div class="process-grid">
                <div class="process-card">
                    <div class="process-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>1. Submit Your Work</h3>
                    <p>Upload your research, thesis, or project documents to our secure platform</p>
                </div>

                <div class="process-card">
                    <div class="process-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>2. Blockchain Protection</h3>
                    <p>Your work is encrypted and recorded on the blockchain for permanent protection</p>
                </div>

                <div class="process-card">
                    <div class="process-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>3. Get Certified</h3>
                    <p>Receive your tamper-proof digital certificate and share with confidence</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script type="importmap">
    {
        "imports": {
            "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
            "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"
        }
    }
    </script>
    <script type="module" src="{{ asset('assets/js/ip3d/ip-world.js') }}"></script>
@endpush
