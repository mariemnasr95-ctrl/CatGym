
<x-app-layout>
    <div class="home-shell">

        {{-- HERO SECTION --}}
        <section class="home-hero">
            <div class="home-hero-copy">
                <p class="home-kicker">CATGYM · PERFORMANCE CLUB</p>

                <h1>
                    BUILT<br>
                    TO <span>BE</span><br>
                    STRONGER.
                </h1>

                <p>
                    Your goals. Your discipline. Your progress.
                    Train smarter with expert coaches, personalized
                    programs and a community that pushes you forward.
                </p>

                <div class="home-hero-actions">
                    <a href="{{ route('plans.index') }}" class="btn">
                        Explore memberships <span>↗</span>
                    </a>

                    <a href="{{ route('classes.index') }}" class="btn-ghost">
                        Discover classes
                    </a>
                </div>

                <div class="hero-note">
                    <span class="hero-note-line"></span>
                    NO SHORTCUTS. JUST PROGRESS.
                </div>
            </div>

            <div class="home-hero-visual">
                <img
                    src="{{ asset('images/gym-interior.webp') }}"
                    alt="CatGym premium training space"
                >

                <div class="home-hero-stamp">
                    <span>YOUR NEXT LEVEL STARTS HERE</span>
                    TRAIN WITH PURPOSE.
                </div>
            </div>
        </section>

        {{-- QUICK INFO --}}
        <section class="home-stats">
            <div class="home-stat">
                <strong>01</strong>
                <span>Find your discipline</span>
            </div>

            <div class="home-stat">
                <strong>02</strong>
                <span>Build your routine</span>
            </div>

            <div class="home-stat">
                <strong>03</strong>
                <span>Track your progress</span>
            </div>
        </section>

        {{-- INTRODUCTION --}}
        <section class="home-section">
            <div class="home-section-head">
                <div>
                    <p class="home-kicker">MORE THAN A WORKOUT</p>
                    <h2>THE WORK<br>STARTS HERE.</h2>
                </div>

                <p>
                    Training is not just about lifting weights.
                    It's about building consistency, finding balance
                    and becoming stronger every day.
                </p>
            </div>

            <div class="training-feature">
                <div class="training-feature-image">
                    <img
                        src="{{ asset('images/strength-equipment.webp') }}"
                        alt="Strength training equipment"
                        loading="lazy"
                    >
                </div>

                <div class="training-feature-copy">
                    <p class="home-kicker">01 / STRENGTH & PERFORMANCE</p>

                    <h3>MAKE<br>EVERY REP<br>COUNT.</h3>

                    <p>
                        Whether you're starting out or pushing your
                        limits, discover training opportunities that
                        match your ambitions.
                    </p>

                    <a href="{{ route('classes.index') }}" class="btn">
                        Explore training →
                    </a>
                </div>
            </div>
        </section>

        {{-- PROGRAMS --}}
        <section class="home-section">
            <div class="home-section-head">
                <div>
                    <p class="home-kicker">FIND YOUR FOCUS</p>
                    <h2>YOUR TRAINING.<br>YOUR RULES.</h2>
                </div>

                <p>
                    Different goals. Different approaches.
                    One place to work towards your best.
                </p>
            </div>

            <div class="home-programs">

                <a href="{{ route('classes.index') }}" class="program-card">
                    <img
                        src="{{ asset('images/strength-equipment.webp') }}"
                        alt="Strength training"
                        loading="lazy"
                    >

                    <div class="program-card-content">
                        <span class="number">01 / BUILD</span>
                        <h3>STRENGTH</h3>
                        <p>Build power. Develop confidence.</p>
                    </div>
                </a>

                <a href="{{ route('classes.index') }}" class="program-card">
                    <img
                        src="{{ asset('images/training-editorial.webp') }}"
                        alt="Functional training"
                        loading="lazy"
                    >

                    <div class="program-card-content">
                        <span class="number">02 / MOVE</span>
                        <h3>CONDITIONING</h3>
                        <p>Improve endurance and performance.</p>
                    </div>
                </a>

                <a href="{{ route('diet.index') }}" class="program-card">
                    <img
                        src="{{ asset('images/nutrition-routine.webp') }}"
                        alt="Healthy nutrition routine"
                        loading="lazy"
                    >

                    <div class="program-card-content">
                        <span class="number">03 / RECOVER</span>
                        <h3>NUTRITION</h3>
                        <p>Support your training from within.</p>
                    </div>
                </a>

            </div>
        </section>

        {{-- LIFESTYLE --}}
        <section class="home-section">
            <div class="home-section-head">
                <div>
                    <p class="home-kicker">THE CATGYM APPROACH</p>
                    <h2>STRONGER<br>IN EVERY WAY.</h2>
                </div>
            </div>

            <div class="lifestyle-grid">

                <a href="{{ route('coaches.index') }}" class="lifestyle-card">
                    <img
                        src="{{ asset('images/gym-interior.webp') }}"
                        alt="CatGym training environment"
                        loading="lazy"
                    >

                    <div class="lifestyle-card-copy">
                        <p class="home-kicker">EXPERT GUIDANCE</p>
                        <h3>TRAIN WITH<br>THE BEST.</h3>
                        <p>
                            Meet your coaches and find the guidance
                            you need to keep moving forward.
                        </p>
                    </div>
                </a>

                <a href="{{ route('diet.index') }}" class="lifestyle-card">
                    <img
                        src="{{ asset('images/nutrition-routine.webp') }}"
                        alt="Balanced nutrition and fitness routine"
                        loading="lazy"
                    >

                    <div class="lifestyle-card-copy">
                        <p class="home-kicker">BEYOND THE GYM</p>
                        <h3>FUEL YOUR<br>PROGRESS.</h3>
                        <p>
                            Build healthier habits and make
                            nutrition part of your routine.
                        </p>
                    </div>
                </a>

            </div>
        </section>

        {{-- FINAL CTA --}}
        <section class="home-cta">
            <div>
                <p class="home-kicker">THE NEXT MOVE IS YOURS</p>
                <h2>READY TO GET<br>STRONGER?</h2>
                <p>
                    Stop waiting for the perfect moment.
                    Start building your next chapter.
                </p>
            </div>

            <a href="{{ route('plans.index') }}" class="btn-ghost">
                Find your membership →
            </a>
        </section>

        <footer class="home-footer">
            <span class="brand">CAT<span>GYM</span></span>
            <p>DISCIPLINE. PERFORMANCE. PROGRESS.</p>
            <span>© {{ date('Y') }} CATGYM</span>
        </footer>

    </div>
</x-app-layout>
