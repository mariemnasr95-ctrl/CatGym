
<x-app-layout>
    <div class="coach-studio coach-earnings">

        <div class="coach-page-top">
            <a href="{{ route('dashboard') }}" class="coach-back-link">← BACK TO STUDIO</a>
            <span class="coach-eyebrow">CATGYM / FINANCIAL OVERVIEW</span>
        </div>

        <section class="earnings-hero">
            <div>
                <span class="coach-eyebrow">YOUR WORK HAS VALUE</span>
                <h1>YOUR<br><span>EARNINGS.</span></h1>
                <p>A clear view of your salary, payments and appreciation from clients.</p>
            </div>
            <div class="earnings-hero-mark">CG</div>
        </section>

        {{-- FINANCIAL SUMMARY --}}
        <section class="coach-section">
            <div class="coach-section-heading">
                <div>
                    <span class="coach-eyebrow">FINANCIAL SUMMARY</span>
                    <h2>THE NUMBERS.</h2>
                </div>
                <span class="coach-section-index">01 / SUMMARY</span>
            </div>

            <div class="coach-stats-grid earnings-stats">
                <article class="coach-stat-card">
                    <span class="coach-stat-icon">◈</span>
                    <span class="coach-stat-label">MONTHLY SALARY</span>
                    <strong>{{ number_format($coach->monthly_salary ?? 0, 2) }}</strong>
                    <small>TND / MONTH</small>
                </article>

                <article class="coach-stat-card">
                    <span class="coach-stat-icon">✓</span>
                    <span class="coach-stat-label">SALARY PAID THIS YEAR</span>
                    <strong>{{ number_format($paidYear, 2) }}</strong>
                    <small>TND / {{ now()->year }}</small>
                </article>

                <article class="coach-stat-card">
                    <span class="coach-stat-icon">↗</span>
                    <span class="coach-stat-label">TIPS THIS MONTH</span>
                    <strong>{{ number_format($tipsMonth, 2) }}</strong>
                    <small>TND / THIS MONTH</small>
                </article>

                <article class="coach-stat-card">
                    <span class="coach-stat-icon">＋</span>
                    <span class="coach-stat-label">TOTAL TIPS</span>
                    <strong>{{ number_format($tipsTotal, 2) }}</strong>
                    <small>TND / ALL TIME</small>
                </article>
            </div>
        </section>

        {{-- SALARY HISTORY --}}
        <section class="coach-section">
            <div class="coach-section-heading">
                <div>
                    <span class="coach-eyebrow">PAYMENT RECORDS</span>
                    <h2>SALARY HISTORY.</h2>
                </div>
                <span class="coach-section-index">02 / PAYMENTS</span>
            </div>

            <div class="coach-table-wrap">
                <table class="coach-table">
                    <thead>
                        <tr>
                            <th>PAYMENT PERIOD</th>
                            <th>PAYMENT DATE</th>
                            <th class="table-right">AMOUNT</th>
                            <th class="table-right">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            <tr>
                                <td>
                                    <strong>{{ $payment->month }}</strong>
                                </td>
                                <td>
                                    {{ $payment->paid_at?->format('d M Y') ?? 'Unknown' }}
                                </td>
                                <td class="table-right">
                                    <strong>{{ number_format($payment->amount, 2) }} TND</strong>
                                </td>
                                <td class="table-right">
                                    <span class="coach-paid-status">✓ PAID</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="coach-table-empty">
                                    No salary payments recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- TIPS BY MONTH --}}
        <section class="coach-section">
            <div class="coach-section-heading">
                <div>
                    <span class="coach-eyebrow">CLIENT APPRECIATION</span>
                    <h2>TIPS OVER TIME.</h2>
                </div>
                <span class="coach-section-index">03 / TIPS</span>
            </div>

            <div class="tips-history">
                @forelse ($tipsByMonth as $month => $sum)
                    <div class="tip-month-row">
                        <div>
                            <span>{{ $month }}</span>
                            <small>CLIENT CONTRIBUTIONS</small>
                        </div>
                        <strong>{{ number_format($sum, 2) }} TND</strong>
                    </div>
                @empty
                    <div class="coach-empty-state">
                        <span>YOUR FIRST THANK YOU</span>
                        <h3>NO TIPS RECORDED YET.</h3>
                        <p>When clients appreciate your work through tips, you'll find them here.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- RECENT TIPS --}}
        <section class="coach-section">
            <div class="coach-section-heading">
                <div>
                    <span class="coach-eyebrow">A LITTLE APPRECIATION</span>
                    <h2>RECENT TIPS.</h2>
                </div>
                <span class="coach-section-index">04 / CLIENTS</span>
            </div>

            <div class="recent-tips-list">
                @forelse ($tips->take(10) as $tip)
                    <article class="recent-tip-card">
                        <div class="tip-avatar">
                            {{ strtoupper(substr($tip->client_name, 0, 1)) }}
                        </div>

                        <div class="tip-client-info">
                            <strong>{{ $tip->client_name }}</strong>
                            <span>{{ $tip->created_at?->format('d M Y') }}</span>

                            @if ($tip->message)
                                <p>“{{ $tip->message }}”</p>
                            @endif
                        </div>

                        <strong class="tip-amount">
                            +{{ number_format($tip->amount, 2) }} TND
                        </strong>
                    </article>
                @empty
                    <div class="coach-empty-state">
                        <span>CLIENT APPRECIATION</span>
                        <h3>NOTHING HERE JUST YET.</h3>
                        <p>Your recent tips will appear here.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <footer class="coach-footer">
            <span class="brand">CAT<span>GYM</span></span>
            <p>YOUR DEDICATION MAKES A DIFFERENCE.</p>
            <a href="{{ route('dashboard') }}">BACK TO STUDIO ↗</a>
        </footer>

    </div>
</x-app-layout>
