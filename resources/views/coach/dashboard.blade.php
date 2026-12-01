
<x-app-layout>
    <div class="coach-studio">

        {{-- HERO --}}
        <section class="coach-hero">
            <div class="coach-hero-copy">
                <span class="coach-eyebrow">CATGYM / COACH STUDIO</span>
                <h1>LEAD.<br><span>INSPIRE.</span><br>PERFORM.</h1>
                <p>
                    Welcome back, {{ auth()->user()->name }}.
                    Your work shapes stronger people. Let's make today count.
                </p>

                <div class="coach-hero-actions">
                    <a href="{{ route('coach.classes.create') }}" class="coach-btn">
                        + Create a class
                    </a>
                    <a href="{{ route('coach.earnings') }}" class="coach-link">
                        View earnings ↗
                    </a>
                </div>
            </div>

            <div class="coach-hero-image">
                <img src="{{ asset('images/strength-equipment.webp') }}"
                     alt="CatGym training equipment">
                <div class="coach-hero-image-label">
                    <span>CATGYM / COACHING</span>
                    <strong>BUILT ON DISCIPLINE.</strong>
                </div>
                <span class="coach-hero-index">01</span>
            </div>
        </section>

        {{-- FEEDBACK --}}
        @if (session('success'))
            <div class="coach-alert coach-alert-success">
                <span>✓</span> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="coach-alert coach-alert-error">
                <span>!</span> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="coach-alert coach-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- OVERVIEW --}}
        <section class="coach-section">
            <div class="coach-section-heading">
                <div>
                    <span class="coach-eyebrow">YOUR PERFORMANCE</span>
                    <h2>THE OVERVIEW.</h2>
                </div>
                <span class="coach-section-index">01 / OVERVIEW</span>
            </div>

            <div class="coach-stats-grid">
                <a href="{{ route('coach.earnings') }}" class="coach-stat-card">
                    <span class="coach-stat-icon">◈</span>
                    <span class="coach-stat-label">MONTHLY SALARY</span>
                    <strong>{{ number_format($coach->monthly_salary ?? 0, 2) }}</strong>
                    <small>TND / MONTH</small>
                </a>

                <a href="{{ route('coach.earnings') }}" class="coach-stat-card">
                    <span class="coach-stat-icon">↗</span>
                    <span class="coach-stat-label">TIPS THIS MONTH</span>
                    <strong>{{ number_format($tipsMonth, 2) }}</strong>
                    <small>TND / THIS MONTH</small>
                </a>

                <a href="{{ route('coach.earnings') }}" class="coach-stat-card">
                    <span class="coach-stat-icon">＋</span>
                    <span class="coach-stat-label">TOTAL TIPS</span>
                    <strong>{{ number_format($tipsTotal, 2) }}</strong>
                    <small>TND / ALL TIME</small>
                </a>

                <a href="{{ route('consultations.index') }}" class="coach-stat-card">
                    <span class="coach-stat-icon">▤</span>
                    <span class="coach-stat-label">PENDING REPORTS</span>
                    <strong>{{ $pending }}</strong>
                    <small>AWAITING YOUR ATTENTION</small>
                </a>
            </div>
        </section>

        {{-- CLASS MANAGEMENT --}}
        <section class="coach-section">
            <div class="coach-section-heading">
                <div>
                    <span class="coach-eyebrow">YOUR PROGRAMS</span>
                    <h2>MANAGE YOUR CLASSES.</h2>
                </div>

                <a href="{{ route('coach.classes.create') }}" class="coach-btn">
                    + New class
                </a>
            </div>

            <div class="coach-class-summary">
                <div>
                    <strong>{{ $classes->count() }}</strong>
                    <span>CLASSES CREATED</span>
                </div>
                <div>
                    <strong>{{ $classes->sum('booked') }}</strong>
                    <span>TOTAL BOOKINGS</span>
                </div>
                <div>
                    <strong>{{ $classes->sum('capacity') }}</strong>
                    <span>TOTAL CAPACITY</span>
                </div>
            </div>

            <div class="coach-classes-list">
                @forelse ($classes as $class)
                    @php
                        $capacity = max((int) $class->capacity, 0);
                        $booked = (int) $class->booked;
                        $percentage = $capacity > 0
                            ? min(100, round(($booked / $capacity) * 100))
                            : 0;
                    @endphp

                    <article class="coach-class-card">
                        <div class="coach-class-day">
                            <span>{{ strtoupper(substr($class->day, 0, 3)) }}</span>
                            <strong>{{ \Illuminate\Support\Str::limit($class->start_time, 5, '') }}</strong>
                        </div>

                        <div class="coach-class-info">
                            <span class="coach-class-category">
                                {{ $class->category->name }}
                            </span>

                            <h3>{{ $class->title }}</h3>

                            <p>
                                {{ number_format($class->price, 2) }} TND
                                <span>·</span>
                                {{ ucfirst($class->level) }}
                            </p>
                        </div>

                        <div class="coach-class-capacity">
                            <div class="capacity-heading">
                                <span>BOOKING CAPACITY</span>
                                <strong>{{ $booked }}/{{ $capacity }}</strong>
                            </div>

                            <div class="capacity-track">
                                <div class="capacity-fill"
                                     style="width: {{ $percentage }}%"></div>
                            </div>

                            <small>
                                {{ max(0, $capacity - $booked) }} spots remaining
                            </small>
                        </div>

                        <div class="coach-class-actions">
                            <a href="{{ route('classes.show', $class) }}"
                               title="View class">↗</a>

                            <a href="{{ route('coach.classes.edit', $class) }}"
                               class="coach-edit-action">EDIT</a>

                            <form method="POST"
                                  action="{{ route('coach.classes.destroy', $class) }}"
                                  onsubmit="return confirm('Delete this class and its bookings?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">DELETE</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="coach-empty-state">
                        <span>YOUR FIRST CLASS</span>
                        <h3>EVERY GREAT COACH STARTS SOMEWHERE.</h3>
                        <p>Create your first training session and invite members to join.</p>
                        <a href="{{ route('coach.classes.create') }}" class="coach-btn">
                            Create your first class →
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- COACH TOOLS --}}
        <section class="coach-section">
            <div class="coach-section-heading">
                <div>
                    <span class="coach-eyebrow">YOUR WORKSPACE</span>
                    <h2>MORE THAN TRAINING.</h2>
                </div>
            </div>

            <div class="coach-tools-grid">
                <a href="{{ route('diet.create') }}" class="coach-tool-card">
                    <span>01 / NUTRITION</span>
                    <div class="coach-tool-icon">✳</div>
                    <h3>CREATE DIET PLANS</h3>
                    <p>Help clients build healthier habits beyond the gym.</p>
                    <b>OPEN TOOL ↗</b>
                </a>

                <a href="{{ route('consultations.index') }}" class="coach-tool-card">
                    <span>02 / CONSULTATIONS</span>
                    <div class="coach-tool-icon">▤</div>
                    <h3>CLIENT REPORTS</h3>
                    <p>Review consultations and respond to your clients.</p>
                    <b>OPEN TOOL ↗</b>
                </a>

                <a href="{{ route('direct.index') }}" class="coach-tool-card">
                    <span>03 / COMMUNICATION</span>
                    <div class="coach-tool-icon">✉</div>
                    <h3>YOUR MESSAGES</h3>
                    <p>Stay connected with the people you train.</p>
                    <b>OPEN TOOL ↗</b>
                </a>

                <a href="{{ route('coach.earnings') }}" class="coach-tool-card">
                    <span>04 / FINANCES</span>
                    <div class="coach-tool-icon">◈</div>
                    <h3>YOUR EARNINGS</h3>
                    <p>Review salary payments and tips received.</p>
                    <b>OPEN TOOL ↗</b>
                </a>
            </div>
        </section>

        <footer class="coach-footer">
            <span class="brand">CAT<span>GYM</span></span>
            <p>LEAD BY EXAMPLE. INSPIRE THROUGH ACTION.</p>
            <span>COACH STUDIO / © {{ date('Y') }}</span>
        </footer>

    </div>
</x-app-layout>
