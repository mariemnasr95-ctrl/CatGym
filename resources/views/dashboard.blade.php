
<x-app-layout>
    <div class="client-dashboard">

        {{-- Welcome --}}
        <section class="client-welcome">
            <div class="welcome-copy">
                <span class="client-eyebrow">CATGYM / YOUR PERSONAL SPACE</span>
                <h1>LET'S GET<br><span>STRONGER,</span><br>{{ strtoupper(explode(' ', auth()->user()->name)[0]) }}.</h1>
                <p>Your journey doesn't happen by chance. It happens by choice.</p>

                <div class="welcome-actions">
                    <a href="{{ route('classes.index') }}" class="client-btn">
                        Explore classes <span>↗</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="client-text-link">
                        Edit profile →
                    </a>
                </div>
            </div>

            <div class="welcome-image">
                <img src="{{ asset('images/training-editorial.webp') }}"
                     alt="Training at CatGym">
                <div class="welcome-image-caption">
                    <span>YOUR TIME.</span>
                    <strong>YOUR PROGRESS.</strong>
                </div>
                <div class="welcome-image-number">01</div>
            </div>
        </section>

        {{-- Notifications --}}
        @if (session('success'))
            <div class="client-alert success">
                <span>✓</span> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="client-alert error">
                <span>!</span> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="client-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Overview --}}
        <section class="client-overview">
            <div class="client-section-heading">
                <div>
                    <span class="client-eyebrow">YOUR ACTIVITY</span>
                    <h2>THE OVERVIEW.</h2>
                </div>
                <span class="client-section-note">YOUR FITNESS SPACE / 01</span>
            </div>

            <div class="client-stat-grid">
                <article class="client-stat-card">
                    <div class="stat-icon">▣</div>
                    <span>ACTIVE MEMBERSHIP</span>
                    <strong>{{ $subscription ? 'ACTIVE' : 'NONE' }}</strong>
                    <small>{{ $subscription ? $subscription->plan_name : 'Choose your plan' }}</small>
                </article>

                <article class="client-stat-card">
                    <div class="stat-icon">↗</div>
                    <span>MY BOOKINGS</span>
                    <strong>{{ $bookings->count() }}</strong>
                    <small>Reserved sessions</small>
                </article>

                <article class="client-stat-card">
                    <div class="stat-icon">♡</div>
                    <span>MY FAVORITES</span>
                    <strong>{{ $favorites->count() }}</strong>
                    <small>Saved classes</small>
                </article>
            </div>
        </section>

        {{-- Membership --}}
        <section class="client-membership-section">
            <div class="client-section-heading">
                <div>
                    <span class="client-eyebrow">MEMBERSHIP</span>
                    <h2>YOUR ACCESS.</h2>
                </div>
                <a href="{{ route('plans.index') }}" class="client-text-link">
                    View all plans →
                </a>
            </div>

            @if ($subscription)
                <div class="membership-card">
                    <div class="membership-card-top">
                        <span>CATGYM / MEMBER CARD</span>
                        <span class="membership-status">
                            <i></i> ACTIVE
                        </span>
                    </div>

                    <div class="membership-main">
                        <div>
                            <p>YOUR MEMBERSHIP</p>
                            <h3>{{ $subscription->plan_name }}</h3>
                        </div>
                        <div class="membership-symbol">CG</div>
                    </div>

                    <div class="membership-details">
                        <div>
                            <span>MEMBER</span>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <div>
                            <span>PLAN VALUE</span>
                            <strong>{{ number_format($subscription->price, 2) }} TND</strong>
                        </div>
                        <div>
                            <span>VALID UNTIL</span>
                            <strong>{{ $subscription->end_date->format('d M Y') }}</strong>
                        </div>
                    </div>

                    <div class="membership-cancel">
                        <details>
                            <summary>Manage membership</summary>
                            <form method="POST"
                                  action="{{ route('subscriptions.cancel', $subscription) }}">
                                @csrf
                                @method('DELETE')

                                <label for="cancel_reason">Why are you leaving?</label>
                                <select name="cancel_reason" id="cancel_reason" required>
                                    <option value="too_expensive">Too expensive</option>
                                    <option value="moved_away">Moved away</option>
                                    <option value="schedule">Schedule doesn't fit</option>
                                    <option value="coach_left">Coach left</option>
                                    <option value="other">Other</option>
                                </select>

                                <button type="submit">Cancel membership</button>
                            </form>
                        </details>
                    </div>
                </div>
            @else
                <div class="membership-empty">
                    <div class="empty-symbol">+</div>
                    <div>
                        <h3>YOUR NEXT CHAPTER STARTS HERE.</h3>
                        <p>You don't have an active membership yet. Find the plan that matches your goals.</p>
                        <a href="{{ route('plans.index') }}" class="client-btn">
                            Discover memberships →
                        </a>
                    </div>
                </div>
            @endif
        </section>

        {{-- Bookings --}}
        <section class="client-bookings-section">
            <div class="client-section-heading">
                <div>
                    <span class="client-eyebrow">YOUR SCHEDULE</span>
                    <h2>UPCOMING SESSIONS.</h2>
                </div>
                <a href="{{ route('classes.index') }}" class="client-text-link">
                    Find more classes →
                </a>
            </div>

            <div class="client-bookings">
                @forelse ($bookings as $booking)
                    @php
                        $class = $classes[(string) $booking->gym_class_id] ?? null;
                    @endphp

                    @if ($class)
                        <article class="client-booking-card">
                            <div class="booking-date">
                                <span>{{ strtoupper(substr($class->day, 0, 3)) }}</span>
                                <strong>{{ \Illuminate\Support\Str::limit($class->start_time, 5, '') }}</strong>
                            </div>

                            <div class="booking-info">
                                <span class="booking-category">
                                    {{ $class->category->name }}
                                </span>
                                <h3>{{ $class->title }}</h3>
                                <p>
                                    {{ $class->day }}
                                    @if ($class->coach)
                                        · Coach {{ $class->coach->user->name }}
                                    @endif
                                </p>
                            </div>

                            <div class="booking-price">
                                <strong>{{ number_format($class->price, 2) }} TND</strong>
                                <span>PER SESSION</span>
                            </div>

                            <div class="booking-actions">
                                @if ($class->coach)
                                    <a href="{{ route('coaches.show', $class->coach) }}#tip"
                                       title="Contact your coach">↗</a>
                                @endif

                                <form method="POST"
                                      action="{{ route('bookings.destroy', $booking) }}"
                                      onsubmit="return confirm('Cancel this booking?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Cancel</button>
                                </form>
                            </div>
                        </article>
                    @endif
                @empty
                    <div class="client-empty-state">
                        <span>01 / NOTHING SCHEDULED</span>
                        <h3>YOUR FIRST SESSION IS WAITING.</h3>
                        <p>Discover the classes and find your next challenge.</p>
                        <a href="{{ route('classes.index') }}" class="client-btn">
                            Browse classes →
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Favorites --}}
        <section class="client-favorites-section">
            <div class="client-section-heading">
                <div>
                    <span class="client-eyebrow">SAVED FOR LATER</span>
                    <h2>YOUR FAVORITES.</h2>
                </div>
                <span class="client-section-note">YOUR PERSONAL COLLECTION</span>
            </div>

            <div class="client-favorites">
                @forelse ($favorites as $favorite)
                    <a href="{{ route('classes.show', $favorite) }}"
                       class="client-favorite-card">
                        <div class="favorite-heart">♥</div>
                        <span>{{ $favorite->day }}</span>
                        <h3>{{ $favorite->title }}</h3>
                        <p>{{ number_format($favorite->price, 2) }} TND</p>
                        <div class="favorite-open">EXPLORE CLASS ↗</div>
                    </a>
                @empty
                    <div class="client-empty-state">
                        <span>02 / YOUR COLLECTION</span>
                        <h3>KEEP YOUR EYES ON YOUR GOALS.</h3>
                        <p>Save classes you like and find them here whenever you're ready.</p>
                        <a href="{{ route('classes.index') }}" class="client-btn">
                            Discover classes →
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Quick links --}}
        <section class="client-quick-links">
            <div>
                <span class="client-eyebrow">NEED SOMETHING ELSE?</span>
                <h2>YOUR GYM.<br>YOUR COMMUNITY.</h2>
            </div>

            <a href="{{ route('coaches.index') }}">
                <span>01</span>
                <strong>Meet the coaches</strong>
                <b>↗</b>
            </a>

            <a href="{{ route('consultations.index') }}">
                <span>02</span>
                <strong>Consultations</strong>
                <b>↗</b>
            </a>

            <a href="{{ route('direct.index') }}">
                <span>03</span>
                <strong>Messages</strong>
                <b>↗</b>
            </a>

            <a href="{{ route('chat.show') }}">
                <span>04</span>
                <strong>Contact administration</strong>
                <b>↗</b>
            </a>
        </section>

        <footer class="client-footer">
            <span class="brand">CAT<span>GYM</span></span>
            <p>DISCIPLINE IS A DAILY DECISION.</p>
            <a href="{{ route('profile.edit') }}">ACCOUNT SETTINGS ↗</a>
        </footer>

    </div>
</x-app-layout>
