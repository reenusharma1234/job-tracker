<x-app-layout>
    <div class="max-w-6xl mx-auto my-8 px-4">
        <div class="flex justify-between items-center p-6 mb-6 bg-white border border-gray-200 rounded-lg">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Welcome, {{ auth()->user()->name }}</h2>
                <p class="text-sm text-gray-500">Track your job applications in one place.</p>
            </div>
            <a href="{{ route('applications.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md">+ Add Job</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            @foreach ([
                ['Total', $total, 'bg-slate-50 text-slate-700 border-slate-200'],
                ['Applied', $applied, 'bg-blue-50 text-blue-700 border-blue-100'],
                ['Interview', $interview, 'bg-amber-50 text-amber-700 border-amber-100'],
                ['Offer', $offer, 'bg-green-50 text-green-700 border-green-100'],
                ['Rejected', $rejected, 'bg-rose-50 text-rose-700 border-rose-100'],
            ] as [$label, $count, $color])
                <div class="p-4 border rounded-lg {{ $color }}">
                    <p class="text-sm">{{ $label }}</p>
                    <p class="text-2xl font-semibold">{{ $count }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 bg-white border border-gray-200 rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-4">Application Status</h3>
                <div style="position: relative; height: 220px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            <div class="p-6 bg-white border border-gray-200 rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-4">Upcoming Interviews</h3>
                @forelse ($upcoming as $job)
                    <div class="border-b border-gray-100 py-3">
                        <p class="font-medium text-gray-800">{{ $job->company_name }}</p>
                        <p class="text-sm text-gray-500">{{ $job->job_title }} | {{ \Carbon\Carbon::parse($job->interview_date)->format('d M Y') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No upcoming interviews.</p>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Applied', 'Interview', 'Offer', 'Rejected'],
                datasets: [{
                    data: @json($chartData),
                    backgroundColor: ['#93c5fd', '#fcd34d', '#86efac', '#fda4af']
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { position: 'right' } }
            }
        });
    </script>
</x-app-layout>