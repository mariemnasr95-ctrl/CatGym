<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">My earnings</h1>

        <div class="grid md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">Monthly salary</p>
                <p class="text-xl font-bold">{{ number_format($coach->monthly_salary ?? 0, 2) }} TND</p></div>
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">Salary paid this year</p>
                <p class="text-xl font-bold">{{ number_format($paidYear, 2) }} TND</p></div>
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">Tips this month</p>
                <p class="text-xl font-bold">{{ number_format($tipsMonth, 2) }} TND</p></div>
            <div class="bg-white p-4 rounded shadow"><p class="text-sm text-gray-500">Tips total</p>
                <p class="text-xl font-bold">{{ number_format($tipsTotal, 2) }} TND</p></div>
        </div>

        <h2 class="font-semibold mb-2">Salary history</h2>
        <div class="bg-white rounded shadow mb-8 overflow-x-auto">
            <table class="w-full text-sm">
                @forelse ($payments as $payment)
                    <tr class="border-b">
                        <td class="p-3">{{ $payment->month }}</td>
                        <td class="p-3 text-gray-600">
                            Paid on {{ $payment->paid_at?->format('d/m/Y') ?? 'Unknown' }}
                        </td>
                        <td class="p-3 text-right font-semibold">{{ number_format($payment->amount, 2) }} TND</td>
                    </tr>
                @empty
                    <tr><td class="p-3 text-gray-600">No salary payments yet.</td></tr>
                @endforelse
            </table>
        </div>

        <h2 class="font-semibold mb-2">Tips by month</h2>
        <div class="bg-white rounded shadow mb-8">
            @forelse ($tipsByMonth as $month => $sum)
                <div class="flex justify-between p-3 border-b text-sm">
                    <span>{{ $month }}</span><span class="font-semibold">{{ number_format($sum, 2) }} TND</span>
                </div>
            @empty
                <p class="p-3 text-sm text-gray-600">No tips yet.</p>
            @endforelse
        </div>

        <h2 class="font-semibold mb-2">Recent tips</h2>
        @forelse ($tips->take(10) as $tip)
            <div class="bg-white p-3 rounded shadow mb-2 text-sm">
                <div class="flex justify-between">
                    <strong>{{ $tip->client_name }}</strong>
                    <span>{{ number_format($tip->amount, 2) }} TND · {{ $tip->created_at?->format('d/m/Y') }}</span>
                </div>
                @if ($tip->message) <p class="text-gray-600">{{ $tip->message }}</p> @endif
            </div>
        @empty
            <p class="text-sm text-gray-600">No tips yet.</p>
        @endforelse
    </div>
</x-app-layout>
