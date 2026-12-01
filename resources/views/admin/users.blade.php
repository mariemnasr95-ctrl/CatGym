
<x-app-layout>
    <div class="admin-studio">

        <header class="admin-page-hero">
            <div>
                <span class="admin-eyebrow">CATGYM / PEOPLE MANAGEMENT</span>
                <h1>THE <span>PEOPLE.</span></h1>
                <p>Manage your team, welcome new members and keep your community organized.</p>
            </div>
            <div class="admin-page-symbol">♙</div>
        </header>

        <nav class="admin-shortcuts">
            <a href="{{ route('admin.dashboard') }}">◈ OVERVIEW</a>
            <a href="{{ route('admin.users.index') }}" class="active">♙ USERS</a>
            <a href="{{ route('admin.salaries.index') }}">↗ SALARIES</a>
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

        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">ACCOUNT CREATION / 01</span>
                    <h2>GROW YOUR COMMUNITY.</h2>
                    <p>Create a new client or coach account.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}"
                  class="admin-form-card" id="admin-user-form">
                @csrf

                <div class="admin-form-section-title">
                    <span>01</span>
                    <div>
                        <strong>PERSONAL INFORMATION</strong>
                        <small>Basic account details</small>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="user-name">FULL NAME</label>
                        <input id="user-name" name="name" type="text"
                               placeholder="Enter full name"
                               value="{{ old('name') }}" maxlength="100" required>
                    </div>

                    <div class="admin-field">
                        <label for="user-email">EMAIL ADDRESS</label>
                        <input id="user-email" name="email" type="email"
                               placeholder="example@email.com"
                               value="{{ old('email') }}" maxlength="150" required>
                    </div>

                    <div class="admin-field">
                        <label for="user-password">TEMPORARY PASSWORD</label>
                        <input id="user-password" name="password" type="password"
                               placeholder="At least 8 characters" minlength="8" required>
                    </div>

                    <div class="admin-field">
                        <label for="user-role">ACCOUNT TYPE</label>
                        <select id="user-role" name="role" required>
                            <option value="client" @selected(old('role', 'client') === 'client')>
                                Client
                            </option>
                            <option value="coach" @selected(old('role') === 'coach')>
                                Coach
                            </option>
                        </select>
                    </div>
                </div>

                <div class="admin-form-section-title admin-coach-fields-heading">
                    <span>02</span>
                    <div>
                        <strong>COACH PROFILE</strong>
                        <small>Only required when creating a coach account</small>
                    </div>
                </div>

                <div class="admin-form-grid admin-coach-fields">
                    <div class="admin-field">
                        <label for="user-specialty">SPECIALTY</label>
                        <input id="user-specialty" name="specialty"
                               placeholder="e.g. Boxing, Yoga, Strength"
                               value="{{ old('specialty') }}">
                    </div>

                    <div class="admin-field">
                        <label for="user-salary">MONTHLY SALARY (TND)</label>
                        <input id="user-salary" type="number" step="0.01"
                               min="0" max="100000" name="monthly_salary"
                               placeholder="0.00" value="{{ old('monthly_salary') }}">
                    </div>

                    <div class="admin-field full-field">
                        <label for="user-bio">SHORT BIO</label>
                        <textarea id="user-bio" name="bio" rows="3"
                                  maxlength="500"
                                  placeholder="Introduce this coach...">{{ old('bio') }}</textarea>
                    </div>
                </div>

                <div class="admin-form-footer">
                    <span>All accounts are created with the selected role.</span>
                    <button type="submit" class="admin-primary-btn">
                        CREATE ACCOUNT ↗
                    </button>
                </div>
            </form>
        </section>

        {{-- DIRECTORY --}}
        <section class="admin-section">
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">COMMUNITY DIRECTORY / 02</span>
                    <h2>MEMBERS & TEAM.</h2>
                    <p>All registered users in CATGYM.</p>
                </div>
                <span class="admin-section-number">{{ $users->count() }} ACCOUNTS</span>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>MEMBER</th>
                            <th>EMAIL ADDRESS</th>
                            <th>ROLE</th>
                            <th class="admin-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td>
                                    <div class="admin-person-cell">
                                        <span class="admin-person-avatar">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </span>
                                        <strong>{{ $u->name }}</strong>
                                    </div>
                                </td>
                                <td class="admin-email-cell">{{ $u->email }}</td>
                                <td>
                                    <span class="admin-role-badge role-{{ $u->role }}">
                                        {{ strtoupper($u->role) }}
                                    </span>
                                </td>
                                <td class="admin-right">
                                    @if ($u->role !== 'admin' && (string) $u->id !== (string) auth()->id())
                                        <form method="POST"
                                              action="{{ route('admin.users.destroy', $u) }}"
                                              onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-delete-btn">DELETE ACCOUNT</button>
                                        </form>
                                    @else
                                        <span class="admin-protected-label">PROTECTED</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="admin-empty-cell">
                                    No registered accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="admin-footer">
            <div class="admin-footer-brand">CAT<span>GYM</span></div>
            <p>STRONGER TOGETHER.</p>
            <span>PEOPLE MANAGEMENT / {{ now()->year }}</span>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const role = document.getElementById('user-role');
            const coachFields = document.querySelector('.admin-coach-fields');
            const coachHeading = document.querySelector('.admin-coach-fields-heading');
            const specialty = document.getElementById('user-specialty');

            function updateCoachFields() {
                const isCoach = role.value === 'coach';
                coachFields.hidden = !isCoach;
                coachHeading.hidden = !isCoach;
                specialty.required = isCoach;
            }

            role.addEventListener('change', updateCoachFields);
            updateCoachFields();
        });
    </script>
</x-app-layout>
