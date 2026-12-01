
<x-app-layout>
    <div class="admin-studio">

        <header class="admin-page-hero">
            <div>
                <span class="admin-eyebrow">CATGYM / FINANCIAL OPERATIONS</span>
                <h1>TRACK THE <span>DETAILS.</span></h1>
                <p>Keep business costs organized and maintain a clear record of every expense.</p>
            </div>
            <div class="admin-page-symbol">▤</div>
        </header>

        <nav class="admin-shortcuts">
            <a href="{{ route('admin.dashboard') }}">◈ OVERVIEW</a>
            <a href="{{ route('admin.users.index') }}">♙ USERS</a>
            <a href="{{ route('admin.salaries.index') }}">↗ SALARIES</a>
            <a href="{{ route('admin.expenses.index') }}" class="active">▤ EXPENSES</a>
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

        {{-- ADD EXPENSE --}}
        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">NEW TRANSACTION / 01</span>
                    <h2>RECORD AN EXPENSE.</h2>
                    <p>Add a business cost to your financial records.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.expenses.store') }}"
                  class="admin-form-card">
                @csrf

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="expense-category">CATEGORY</label>
                        <select id="expense-category" name="category_id" required>
                            <option value="">Select category</option>
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}"
                                    @selected(old('category_id') == $c->id)>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-field">
                        <label for="expense-amount">AMOUNT (TND)</label>
                        <input id="expense-amount" type="number"
                               step="0.01" min="0.01" max="1000000"
                               name="amount" placeholder="0.00"
                               value="{{ old('amount') }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="expense-date">EXPENSE DATE</label>
                        <input id="expense-date" type="date" name="spent_at"
                               value="{{ old('spent_at', now()->toDateString()) }}"
                               required>
                    </div>

                    <div class="admin-field">
                        <label for="expense-description">DESCRIPTION</label>
                        <input id="expense-description" name="description"
                               maxlength="200" placeholder="What was this expense for?"
                               value="{{ old('description') }}">
                    </div>
                </div>

                <div class="admin-form-footer">
                    <span>Transaction details will be saved to your expense records.</span>
                    <button type="submit" class="admin-primary-btn">
                        + ADD EXPENSE
                    </button>
                </div>
            </form>
        </section>

        {{-- CATEGORY MANAGEMENT --}}
        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">ORGANIZATION / 02</span>
                    <h2>EXPENSE CATEGORIES.</h2>
                    <p>Organize transactions using reusable categories.</p>
                </div>
            </div>

            <div class="admin-category-panel">
                <div class="admin-category-existing">
                    @forelse ($categories as $c)
                        <span>{{ $c->name }}</span>
                    @empty
                        <p>No categories created yet.</p>
                    @endforelse
                </div>

                <form method="POST"
                      action="{{ route('admin.expenses.categories.store') }}"
                      class="admin-category-form">
                    @csrf
                    <input name="name" maxlength="60"
                           placeholder="New category name" required>
                    <button type="submit" class="admin-outline-btn">
                        + ADD CATEGORY
                    </button>
                </form>
            </div>
        </section>

        {{-- TRANSACTIONS --}}
        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">FINANCIAL RECORDS / 03</span>
                    <h2>EXPENSE LEDGER.</h2>
                    <p>Review and manage your most recent business expenses.</p>
                </div>
                <span class="admin-section-number">{{ $expenses->count() }} RECORDS</span>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>DATE</th>
                            <th>CATEGORY</th>
                            <th>DESCRIPTION</th>
                            <th class="admin-right">AMOUNT</th>
                            <th class="admin-right">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $e)
                            <tr>
                                <td>{{ $e->spent_at->format('d M Y') }}</td>
                                <td>
                                    <span class="admin-category-badge">
                                        {{ $names[(string) $e->category_id]->name ?? 'Other' }}
                                    </span>
                                </td>
                                <td class="admin-email-cell">
                                    {{ $e->description ?: '—' }}
                                </td>
                                <td class="admin-right">
                                    <strong class="admin-expense-amount">
                                        {{ number_format($e->amount, 2) }} TND
                                    </strong>
                                </td>
                                <td class="admin-right">
                                    <form method="POST"
                                          action="{{ route('admin.expenses.destroy', $e) }}"
                                          onsubmit="return confirm('Delete this expense record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-delete-btn">
                                            DELETE
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="admin-empty-cell">
                                    No expenses recorded yet. Add your first transaction above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="admin-footer">
            <div class="admin-footer-brand">CAT<span>GYM</span></div>
            <p>EVERY DETAIL COUNTS.</p>
            <span>EXPENSE MANAGEMENT / {{ now()->year }}</span>
        </footer>

    </div>
</x-app-layout>
