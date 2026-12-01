
<x-app-layout>
    <div class="coach-studio coach-form-page">

        <div class="coach-page-top">
            <a href="{{ route('dashboard') }}" class="coach-back-link">
                ← BACK TO STUDIO
            </a>
            <span class="coach-eyebrow">CATGYM / CLASS MANAGEMENT</span>
        </div>

        <section class="coach-form-hero">
            <span class="coach-eyebrow">BUILD YOUR NEXT SESSION</span>
            <h1>{{ $class ? 'REFINE YOUR' : 'CREATE YOUR' }}<br><span>CLASS.</span></h1>
            <p>
                {{ $class
                    ? 'Update your session details and keep your program up to date.'
                    : 'Design a training experience that inspires members to move forward.'
                }}
            </p>
        </section>

        @if ($errors->any())
            <div class="coach-alert coach-alert-error">
                <span>!</span>
                <div>
                    <strong>Please check your information.</strong>
                    <p>{{ $errors->first() }}</p>
                </div>
            </div>
        @endif

        <form method="POST"
              action="{{ $class ? route('coach.classes.update', $class) : route('coach.classes.store') }}"
              class="coach-class-form">

            @csrf
            @if ($class)
                @method('PUT')
            @endif

            <div class="coach-form-heading">
                <span>01 / CLASS INFORMATION</span>
                <small>Tell members what to expect.</small>
            </div>

            <div class="coach-form-field">
                <label for="title">CLASS TITLE</label>
                <input id="title" name="title" type="text"
                       placeholder="e.g. Full Body Strength"
                       value="{{ old('title', $class->title ?? '') }}"
                       maxlength="100" required>
            </div>

            <div class="coach-form-field">
                <label for="description">DESCRIPTION</label>
                <textarea id="description" name="description" rows="4"
                          maxlength="1000"
                          placeholder="Describe your class, its goals and what members can expect...">{{ old('description', $class->description ?? '') }}</textarea>
            </div>

            <div class="coach-form-field">
                <label for="category_id">CATEGORY</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((string) old('category_id', $class->category_id ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="coach-form-heading">
                <span>02 / SCHEDULE & CAPACITY</span>
                <small>Set the session details.</small>
            </div>

            <div class="coach-form-grid">
                <div class="coach-form-field">
                    <label for="day">DAY</label>
                    <select name="day" id="day" required>
                        @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                            <option value="{{ $day }}"
                                @selected(old('day', $class->day ?? 'Monday') === $day)>
                                {{ $day }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="coach-form-field">
                    <label for="start_time">START TIME</label>
                    <input id="start_time" type="time" name="start_time"
                           value="{{ old('start_time', substr($class->start_time ?? '08:00', 0, 5)) }}"
                           required>
                </div>

                <div class="coach-form-field">
                    <label for="capacity">MAXIMUM CAPACITY</label>
                    <input id="capacity" type="number" name="capacity"
                           min="1" max="200" placeholder="e.g. 15"
                           value="{{ old('capacity', $class->capacity ?? '') }}"
                           required>
                </div>

                <div class="coach-form-field">
                    <label for="level">DIFFICULTY LEVEL</label>
                    <select name="level" id="level" required>
                        @foreach (['beginner','intermediate','advanced'] as $level)
                            <option value="{{ $level }}"
                                @selected(old('level', $class->level ?? 'beginner') === $level)>
                                {{ ucfirst($level) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="coach-form-field">
                    <label for="price">PRICE (TND)</label>
                    <input id="price" type="number" step="0.01"
                           min="0" max="1000" name="price"
                           placeholder="e.g. 25.00"
                           value="{{ old('price', $class->price ?? '') }}"
                           required>
                </div>
            </div>

            <div class="coach-form-footer">
                <a href="{{ route('dashboard') }}" class="coach-form-cancel">
                    Cancel
                </a>

                <button type="submit" class="coach-btn">
                    {{ $class ? 'Save changes ↗' : 'Publish class ↗' }}
                </button>
            </div>

        </form>

        <footer class="coach-footer">
            <span class="brand">CAT<span>GYM</span></span>
            <p>DESIGNED FOR PERFORMANCE.</p>
        </footer>

    </div>
</x-app-layout>
