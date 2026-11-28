<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex flex-wrap justify-between items-center mb-4 gap-3">
            <h1 class="text-2xl font-bold">Business dashboard · {{ $label }}</h1>
            <form method="GET" class="flex gap-2 text-sm">
                <select name="month" class="border rounded">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected($m == $month)>{{ \Carbon\Carbon::create(2000, $m, 1)->format('F') }}</option>
                    @endfor
                </select>
                <select name="year" class="border rounded">
                    @for ($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>
                    @endfor
                </select>
                <button class="bg-gray-900 text-white rounded px-3">Apply</button>
            </form>
        </div>

        <div class="grid md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">Revenue</p>
                <p class="text-xl font-bold text-green-700">{{ number_format($kpi['revenue'], 0) }} TND</p></div>
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">Expenses</p>
                <p class="text-xl font-bold text-red-700">{{ number_format($kpi['expenses'], 0) }} TND</p></div>
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">{{ $kpi['net'] >= 0 ? 'Profit' : 'Loss' }}</p>
                <p class="text-xl font-bold {{ $kpi['net'] >= 0 ? 'text-green-700' : 'text-red-700' }}">{{ number_format($kpi['net'], 0) }} TND</p></div>
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">Active subscriptions</p>
                <p class="text-xl font-bold">{{ $kpi['active'] }}</p></div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 p-4 rounded mb-6">
            <h2 class="font-semibold mb-2">Insights</h2>
            <ul class="list-disc ms-5 text-sm space-y-1">
                @foreach ($insights as $i) <li>{{ $i }}</li> @endforeach
            </ul>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded shadow md:col-span-2">
                <h2 class="font-semibold mb-2">Monthly revenue vs expenses · {{ $year }}</h2>
                <div class="relative h-72"><canvas id="c1"></canvas></div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h2 class="font-semibold mb-2">Expenses by category · {{ $label }}</h2>
                <div class="relative h-72"><canvas id="c2"></canvas></div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h2 class="font-semibold mb-2">Revenue by plan · {{ $year }}</h2>
                <div class="relative h-72"><canvas id="c3"></canvas></div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h2 class="font-semibold mb-2">Class occupancy (% of capacity)</h2>
                <div class="relative h-80"><canvas id="c4"></canvas></div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h2 class="font-semibold mb-2">Cancellations by reason · {{ $year }}</h2>
                <div class="relative h-60"><canvas id="c5"></canvas></div>
                <table class="w-full text-sm mt-3">
                    @foreach ($reasons as $r)
                        <tr class="border-t"><td class="py-1">{{ $r['label'] }}</td>
                            <td class="text-right">{{ $r['count'] }}</td>
                            <td class="text-right text-red-700">-{{ number_format($r['lost'], 0) }} TND</td></tr>
                    @endforeach
                </table>
            </div>
        </div>

        <h2 class="font-semibold mt-8 mb-2">Coaches · {{ $year }}</h2>
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-sm">
                <tr class="border-b text-left text-gray-500">
                    <th class="p-3">Coach</th><th class="p-3">Bookings</th>
                    <th class="p-3">Booked value*</th><th class="p-3">Salary paid</th><th class="p-3">Rating</th>
                </tr>
                @foreach ($coachRows as $c)
                    <tr class="border-b">
                        <td class="p-3 font-medium">{{ $c['name'] }}</td>
                        <td class="p-3">{{ $c['bookings'] }}</td>
                        <td class="p-3">{{ number_format($c['value'], 0) }} TND</td>
                        <td class="p-3">{{ number_format($c['salary'], 0) }} TND</td>
                        <td class="p-3">{{ $c['rating'] ? '★ ' . $c['rating'] : '-' }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
        <p class="text-xs text-gray-500 mt-1">*Class price × bookings, an estimate of the value each coach attracts.</p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        const D = @json($chart);
        Chart.defaults.color = '#c9c3d6';
        Chart.defaults.borderColor = 'rgba(255,255,255,.08)';
        const opt = { responsive: true, maintainAspectRatio: false };
        const palette = ['#F2921D', '#F24F13', '#F2C230', '#8082A6', '#6b5478', '#fb923c'];

        new Chart(document.getElementById('c1'), { data: { labels: D.months, datasets: [
            { type: 'bar', label: 'Revenue', data: D.revenue, backgroundColor: '#F2921D' },
            { type: 'bar', label: 'Expenses', data: D.expenses, backgroundColor: '#8082A6' },
            { type: 'line', label: 'Net profit', data: D.net, borderColor: '#F2C230', tension: 0.3 },
        ]}, options: opt });
        new Chart(document.getElementById('c2'), { type: 'doughnut',
            data: { labels: D.catLabels, datasets: [{ data: D.catValues, backgroundColor: palette, borderColor: '#1e1826' }] }, options: opt });
        new Chart(document.getElementById('c3'), { type: 'bar',
            data: { labels: D.planLabels, datasets: [{ label: 'Revenue (TND)', data: D.planValues, backgroundColor: '#F2921D' }] }, options: opt });
        new Chart(document.getElementById('c4'), { type: 'bar',
            data: { labels: D.occLabels, datasets: [{ label: '% full', data: D.occValues, backgroundColor: '#F2C230' }] },
            options: { ...opt, indexAxis: 'y', scales: { x: { min: 0, max: 100 } } } });
        new Chart(document.getElementById('c5'), { type: 'bar',
            data: { labels: D.reasonLabels, datasets: [{ label: 'Cancellations', data: D.reasonCounts, backgroundColor: '#F24F13' }] },
            options: { ...opt, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
    </script>
</x-app-layout>
