
<x-app-layout>
    <div class="admin-studio">

        {{-- HEADER --}}
        <header class="admin-topbar">
            <div>
                <span class="admin-eyebrow">CATGYM / MANAGEMENT SYSTEM</span>
                <h1>CONTROL <span>CENTER.</span></h1>
                <p>Welcome back, {{ auth()->user()->name }}. Here's how your business is performing.</p>
            </div>

            <div class="admin-topbar-right">
                <span class="admin-live"><i></i> SYSTEM OVERVIEW</span>
                <span class="admin-current-date">{{ now()->format('d M Y') }}</span>
            </div>
        </header>

        {{-- NAVIGATION --}}
        <nav class="admin-shortcuts">
            <a href="{{ route('admin.dashboard') }}" class="active">◈ OVERVIEW</a>
            <a href="{{ route('admin.users.index') }}">♙ USERS</a>
            <a href="{{ route('admin.salaries.index') }}">↗ SALARIES</a>
            <a href="{{ route('admin.expenses.index') }}">▤ EXPENSES</a>
            <a href="{{ route('admin.chat.index') }}">✉ MESSAGES</a>
        </nav>

        {{-- FEEDBACK --}}
        @if (session('success'))
            <div class="admin-alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="admin-alert error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="admin-alert error">{{ $errors->first() }}</div>
        @endif

        {{-- PERIOD FILTER --}}
        <section class="admin-period-bar">
            <div>
                <span class="admin-eyebrow">FINANCIAL REPORT</span>
                <h2>{{ $label }}</h2>
            </div>

            <form method="GET" class="admin-period-form">
                <select name="month">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected($m == $month)>
                            {{ \Carbon\Carbon::create(2000, $m, 1)->format('F') }}
                        </option>
                    @endfor
                </select>

                <select name="year">
                    @for ($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>
                    @endfor
                </select>

                <button type="submit">UPDATE REPORT ↗</button>
            </form>
        </section>

        {{-- KPI CARDS --}}
        <section class="admin-kpi-grid">

            <article class="admin-kpi-card revenue-card">
                <div class="admin-kpi-top">
                    <span>01 / TOTAL REVENUE</span>
                    <i>↗</i>
                </div>
                <strong>{{ number_format($kpi['revenue'], 2) }}</strong>
                <small>TND · {{ $label }}</small>
                <div class="admin-kpi-decoration">REVENUE</div>
            </article>

            <article class="admin-kpi-card expense-card">
                <div class="admin-kpi-top">
                    <span>02 / TOTAL EXPENSES</span>
                    <i>↘</i>
                </div>
                <strong>{{ number_format($kpi['expenses'], 2) }}</strong>
                <small>TND · {{ $label }}</small>
                <div class="admin-kpi-decoration">EXPENSES</div>
            </article>

            <article class="admin-kpi-card profit-card">
                <div class="admin-kpi-top">
                    <span>03 / NET RESULT</span>
                    <i>◈</i>
                </div>
                <strong>{{ number_format($kpi['net'], 2) }}</strong>
                <small>TND · {{ $kpi['net'] >= 0 ? 'POSITIVE RESULT' : 'NEGATIVE RESULT' }}</small>
                <div class="admin-kpi-decoration">{{ $kpi['net'] >= 0 ? 'PROFIT' : 'LOSS' }}</div>
            </article>

            <article class="admin-kpi-card subscription-card">
                <div class="admin-kpi-top">
                    <span>04 / ACTIVE MEMBERS</span>
                    <i>♙</i>
                </div>
                <strong>{{ number_format($kpi['active']) }}</strong>
                <small>ACTIVE SUBSCRIPTIONS</small>
                <div class="admin-kpi-decoration">MEMBERS</div>
            </article>

        </section>

        {{-- INSIGHTS --}}
        <section class="admin-insights">
            <div class="admin-insights-heading">
                <div class="admin-insight-symbol">✳</div>
                <div>
                    <span class="admin-eyebrow">BUSINESS INTELLIGENCE</span>
                    <h3>INSIGHTS & OBSERVATIONS</h3>
                </div>
            </div>

            <div class="admin-insight-list">
                @forelse ($insights as $i)
                    <div class="admin-insight-item">
                        <span>↗</span>
                        <p>{{ $i }}</p>
                    </div>
                @empty
                    <p>No insights available for this period.</p>
                @endforelse
            </div>
        </section>

        {{-- MAIN CHART --}}
        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">FINANCIAL ANALYTICS / 01</span>
                    <h2>BUSINESS PERFORMANCE.</h2>
                    <p>Revenue, expenses and net financial results across the year.</p>
                </div>
                <span class="admin-section-number">01 — 05</span>
            </div>

            <div class="admin-chart-card admin-main-chart">
                <div class="admin-chart-heading">
                    <div>
                        <span>YEARLY FINANCIAL OVERVIEW</span>
                        <h3>{{ $year }} / PERFORMANCE</h3>
                    </div>
                    <span class="admin-chart-tag">TND</span>
                </div>
                <div class="admin-chart-container">
                    <canvas id="adminRevenueChart"></canvas>
                </div>
            </div>
        </section>

        {{-- SECONDARY CHARTS --}}
        <section class="admin-chart-grid">

            <article class="admin-chart-card">
                <div class="admin-chart-heading">
                    <div>
                        <span>EXPENSE DISTRIBUTION</span>
                        <h3>WHERE MONEY GOES.</h3>
                    </div>
                    <span class="admin-chart-tag">01</span>
                </div>
                <div class="admin-chart-container">
                    <canvas id="adminExpenseChart"></canvas>
                </div>
            </article>

            <article class="admin-chart-card">
                <div class="admin-chart-heading">
                    <div>
                        <span>SUBSCRIPTION ANALYTICS</span>
                        <h3>REVENUE BY PLAN.</h3>
                    </div>
                    <span class="admin-chart-tag">02</span>
                </div>
                <div class="admin-chart-container">
                    <canvas id="adminPlanChart"></canvas>
                </div>
            </article>

            <article class="admin-chart-card">
                <div class="admin-chart-heading">
                    <div>
                        <span>CLASS ANALYTICS</span>
                        <h3>CLASS OCCUPANCY.</h3>
                    </div>
                    <span class="admin-chart-tag">03</span>
                </div>
                <div class="admin-chart-container tall-chart">
                    <canvas id="adminOccupancyChart"></canvas>
                </div>
            </article>

            <article class="admin-chart-card">
                <div class="admin-chart-heading">
                    <div>
                        <span>SUBSCRIPTION ANALYTICS</span>
                        <h3>CANCELLATION REASONS.</h3>
                    </div>
                    <span class="admin-chart-tag">04</span>
                </div>
                <div class="admin-chart-container">
                    <canvas id="adminCancellationChart"></canvas>
                </div>

                <div class="admin-reasons-list">
                    @foreach ($reasons as $r)
                        <div>
                            <span>{{ $r['label'] }}</span>
                            <strong>{{ $r['count'] }}</strong>
                            <small>-{{ number_format($r['lost'], 2) }} TND</small>
                        </div>
                    @endforeach
                </div>
            </article>

        </section>

        {{-- COACH PERFORMANCE --}}
        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">TEAM PERFORMANCE / 02</span>
                    <h2>THE PEOPLE BEHIND THE PROGRESS.</h2>
                    <p>Coach bookings, estimated class value, salary and ratings.</p>
                </div>
                <a href="{{ route('admin.salaries.index') }}" class="admin-outline-btn">
                    MANAGE SALARIES ↗
                </a>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>COACH</th>
                            <th>BOOKINGS</th>
                            <th>BOOKED VALUE</th>
                            <th>SALARY PAID</th>
                            <th>RATING</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($coachRows as $c)
                            <tr>
                                <td>
                                    <div class="admin-person-cell">
                                        <span class="admin-person-avatar">
                                            {{ strtoupper(substr($c['name'], 0, 1)) }}
                                        </span>
                                        <strong>{{ $c['name'] }}</strong>
                                    </div>
                                </td>
                                <td>{{ $c['bookings'] }}</td>
                                <td>{{ number_format($c['value'], 2) }} TND</td>
                                <td>{{ number_format($c['salary'], 2) }} TND</td>
                                <td>
                                    <span class="admin-rating">
                                        {{ $c['rating'] ? '★ '.$c['rating'] : '—' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="admin-empty-cell">
                                    No coach performance data available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="admin-table-note">
                * Booked value is an estimate calculated from class price × bookings.
            </p>
        </section>

        {{-- QUICK ACTIONS --}}
        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">MANAGEMENT TOOLS / 03</span>
                    <h2>TAKE CONTROL.</h2>
                </div>
            </div>

            <div class="admin-action-grid">
                <a href="{{ route('admin.users.index') }}" class="admin-action-card">
                    <span>01 / PEOPLE</span>
                    <i>♙</i>
                    <h3>USER MANAGEMENT</h3>
                    <p>Create client and coach accounts and manage access.</p>
                    <b>MANAGE USERS ↗</b>
                </a>

                <a href="{{ route('admin.salaries.index') }}" class="admin-action-card">
                    <span>02 / PAYROLL</span>
                    <i>◈</i>
                    <h3>COACH SALARIES</h3>
                    <p>Update salaries and record monthly payments.</p>
                    <b>MANAGE PAYROLL ↗</b>
                </a>

                <a href="{{ route('admin.expenses.index') }}" class="admin-action-card">
                    <span>03 / FINANCE</span>
                    <i>▤</i>
                    <h3>EXPENSE TRACKER</h3>
                    <p>Record costs and organize business expenses.</p>
                    <b>TRACK EXPENSES ↗</b>
                </a>

                <a href="{{ route('admin.chat.index') }}" class="admin-action-card">
                    <span>04 / COMMUNICATION</span>
                    <i>✉</i>
                    <h3>ADMIN MESSAGES</h3>
                    <p>Access conversations and communicate with members.</p>
                    <b>OPEN MESSAGES ↗</b>
                </a>
            </div>
        </section>

        <footer class="admin-footer">
            <div class="admin-footer-brand">CAT<span>GYM</span></div>
            <p>BUILT ON DISCIPLINE. MANAGED WITH VISION.</p>
            <span>ADMIN CONTROL ROOM / {{ now()->year }}</span>
        </footer>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const D = @json($chart);

            Chart.defaults.color = '#9baab5';
            Chart.defaults.borderColor = 'rgba(255,255,255,.07)';
            Chart.defaults.font.family = 'Arial, sans-serif';
            Chart.defaults.font.size = 11;

            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 18
                        }
                    }
                }
            };

            const palette = [
                '#c11720', '#679cbc', '#e8b65c',
                '#648b79', '#8c78a8', '#d47c55',
                '#8b9ba8'
            ];

            new Chart(document.getElementById('adminRevenueChart'), {
                data: {
                    labels: D.months,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Revenue',
                            data: D.revenue,
                            backgroundColor: 'rgba(103,156,188,.75)',
                            borderRadius: 5,
                            maxBarThickness: 24
                        },
                        {
                            type: 'bar',
                            label: 'Expenses',
                            data: D.expenses,
                            backgroundColor: 'rgba(193,23,32,.75)',
                            borderRadius: 5,
                            maxBarThickness: 24
                        },
                        {
                            type: 'line',
                            label: 'Net result',
                            data: D.net,
                            borderColor: '#e8b65c',
                            backgroundColor: 'rgba(232,182,92,.1)',
                            pointBackgroundColor: '#e8b65c',
                            pointRadius: 3,
                            tension: .35,
                            fill: false
                        }
                    ]
                },
                options: {
                    ...commonOptions,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true }
                    }
                }
            });

            new Chart(document.getElementById('adminExpenseChart'), {
                type: 'doughnut',
                data: {
                    labels: D.catLabels,
                    datasets: [{
                        data: D.catValues,
                        backgroundColor: palette,
                        borderColor: '#14212b',
                        borderWidth: 4,
                        hoverOffset: 7
                    }]
                },
                options: {
                    ...commonOptions,
                    cutout: '68%'
                }
            });

            new Chart(document.getElementById('adminPlanChart'), {
                type: 'bar',
                data: {
                    labels: D.planLabels,
                    datasets: [{
                        label: 'Revenue (TND)',
                        data: D.planValues,
                        backgroundColor: 'rgba(103,156,188,.8)',
                        borderRadius: 5,
                        maxBarThickness: 35
                    }]
                },
                options: {
                    ...commonOptions,
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true }
                    }
                }
            });

            new Chart(document.getElementById('adminOccupancyChart'), {
                type: 'bar',
                data: {
                    labels: D.occLabels,
                    datasets: [{
                        label: 'Capacity used (%)',
                        data: D.occValues,
                        backgroundColor: D.occValues.map(v =>
                            v < 40 ? '#c17b56' : v < 75 ? '#679cbc' : '#648b79'
                        ),
                        borderRadius: 4,
                        maxBarThickness: 22
                    }]
                },
                options: {
                    ...commonOptions,
                    indexAxis: 'y',
                    scales: {
                        x: { min: 0, max: 100 },
                        y: { grid: { display: false } }
                    }
                }
            });

            new Chart(document.getElementById('adminCancellationChart'), {
                type: 'bar',
                data: {
                    labels: D.reasonLabels,
                    datasets: [{
                        label: 'Cancellations',
                        data: D.reasonCounts,
                        backgroundColor: 'rgba(193,23,32,.8)',
                        borderRadius: 4,
                        maxBarThickness: 30
                    }]
                },
                options: {
                    ...commonOptions,
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
