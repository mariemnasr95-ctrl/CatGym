<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <section class="hero">
            <p class="eyebrow">More than a gym</p>
            <h1 class="text-5xl md:text-7xl mt-3 leading-none">
                Stronger <span class="accent">members</span><br>brighter tomorrows
            </h1>
            <p class="mt-5 max-w-xl text-gray-500">
                Classes, coaches, nutrition plans and one-to-one consultations, all in one place.
            </p>
            <div class="flex gap-3 mt-8">
                <a href="{{ route('plans.index') }}" class="btn">Start your journey →</a>
                <a href="{{ route('classes.index') }}" class="btn-ghost">Browse classes</a>
            </div>
        </section>

        <div class="grid md:grid-cols-3 gap-4 mt-6">
            @foreach ([['Strength training','Build real strength with expert guidance.'],['Conditioning','Push limits. Boost endurance.'],['Recovery','Because stronger tomorrows need rest.']] as $i => [$t, $d])
                <a href="{{ route('classes.index') }}" class="bg-white rounded p-6 shadow hover:bg-gray-50 block">
                    <span class="eyebrow">0{{ $i + 1 }}</span>
                    <h2 class="text-xl font-bold mt-2">{{ $t }}</h2>
                    <p class="text-sm text-gray-500 mt-1">{{ $d }}</p>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
