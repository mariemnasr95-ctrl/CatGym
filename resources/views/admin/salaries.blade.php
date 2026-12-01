
<x-app-layout>
    <div class="admin-studio">

        <header class="admin-page-hero">
            <div>
                <span class="admin-eyebrow">CATGYM / FINANCIAL OPERATIONS</span>
                <h1>COACH <span>PAYROLL.</span></h1>
                <p>Manage compensation, update monthly salaries and track payments.</p>
            </div>
            <div class="admin-page-symbol">◈</div>
        </header>

        <nav class="admin-shortcuts">
            <a href="{{ route('admin.dashboard') }}">◈ OVERVIEW</a>
            <a href="{{ route('admin.users.index') }}">♙ USERS</a>
            <a href="{{ route('admin.salaries.index') }}" class="active">↗ SALARIES</a>
            <a href="{{ route('admin.expenses.index') }}">▤ EXPENSES</a>
            <a href="{{ route('admin.chat.index') }}">✉ MESSAGES</a>
        </nav>

        @if (session('success'))
            <div class="admin-alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="admin-alert error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="admin-alert error">{{ $errors->first() }}</div>
        @endif

        <section class="admin-period-bar">
            <div>
                <span class="admin-eyebrow">PAYROLL PERIOD</span>
                <h2>{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}</h2>
            </div>

            <form method="GET" class="admin-period-form">
                <input type="month" name="month" value="{{ $month }}" required>
                <button type="submit">VIEW PERIOD ↗</button>
            </form>
        </section>

        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">TEAM COMPENSATION / 01</span>
                    <h2>MONTHLY PAYROLL.</h2>
                    <p>Update salaries and record payments for the selected month.</p>
                </div>
                <span class="admin-section-number">{{ $coaches->count() }} COACHES</span>
            </div>

            <div class="admin-payroll-list">
                @forelse ($coaches as $c)
                    @php
                        $isPaid = in_array((string) $c->user_id, $paid);
                    @endphp

                    <article class="admin-payroll-card">
                        <div class="admin-payroll-person">
                            <span class="admin-person-avatar">
                                {{ strtoupper(substr($c->user->name ?? '?', 0, 1)) }}
                            </span>
                            <div>
                                <strong>{{ $c->user->name ?? 'Unknown coach' }}</strong>
                                <span>{{ $c->specialty }}</span>
                            </div>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.salaries.update', $c) }}"
                              class="admin-salary-edit">
                            @csrf
                            @method('PUT')
                            <label for="salary-{{ $c->id }}">MONTHLY SALARY</label>
                            <div>
                                <input id="salary-{{ $c->id }}" type="number"
                                       step="0.01" min="0" max="100000"
                                       name="monthly_salary"
                                       value="{{ $c->monthly_salary ?? 0 }}" required>
                                <span>TND</span>
                                <button type="submit">SAVE</button>
                            </div>
                        </form>

                        <div class="admin-payroll-status">
                            @if ($isPaid)
                                <span class="admin-paid-badge">✓ PAID</span>
                                <small>{{ $month }}</small>
                            @else
                                <span class="admin-unpaid-badge">● PENDING</span>
                                <form method="POST"
                                      action="{{ route('admin.salaries.pay', $c) }}"
                                      onsubmit="return confirm('Record salary payment for {{ addslashes($c->user->name ?? 'this coach') }}?')">
                                    @csrf
                                    <input type="hidden" name="month" value="{{ $month }}">
                                    <button type="submit" class="admin-primary-btn">
                                        PAY SALARY ↗
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="admin-empty-panel">
                        <h3>NO COACHES REGISTERED.</h3>
                        <p>Create a coach account to start managing payroll.</p>
                        <a href="{{ route('admin.users.index') }}" class="admin-primary-btn">
                            ADD A COACH ↗
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">PAYMENT RECORDS / 02</span>
                    <h2>RECENT TRANSACTIONS.</h2>
                    <p>Your latest recorded salary payments.</p>
                </div>
                <span class="admin-section-number">LAST 30 PAYMENTS</span>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>COACH</th>
                            <th>PERIOD</th>
                            <th>PAYMENT DATE</th>
                            <th class="admin-right">AMOUNT</th>
                            <th class="admin-right">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($history as $h)
                            <tr>
                                <td>
                                    <strong>
                                        {{ optional($coaches->firstWhere('user_id', $h->coach_user_id))->user->name ?? 'Coach' }}
                                    </strong>
                                </td>
                                <td>{{ $h->month }}</td>
                                <td>{{ $h->paid_at?->format('d M Y') ?? '—' }}</td>
                                <td class="admin-right">
                                    <strong>{{ number_format($h->amount, 2) }} TND</strong>
                                </td>
                                <td class="admin-right">
                                    <span class="admin-paid-badge">✓ RECORDED</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="admin-empty-cell">
                                    No salary payments recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="admin-footer">
            <div class="admin-footer-brand">CAT<span>GYM</span></div>
            <p>REWARD DEDICATION.</p>
            <span>PAYROLL / {{ now()->year }}</span>
        </footer>

    </div>
</x-app-layout>
