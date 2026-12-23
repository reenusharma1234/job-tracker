<x-app-layout>
    <div class="max-w-5xl mx-auto my-8 p-6">
        <h2 class="text-xl font-bold mb-4">Dashboard</h2>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach (['Total' => $total, 'Applied' => $applied, 'Interview' => $interview, 'Offer' => $offer, 'Rejected' => $rejected] as $label => $count)
                <div class="p-4 bg-white rounded shadow text-center">
                    <p class="text-gray-500">{{ $label }}</p>
                    <p class="text-3xl font-bold">{{ $count }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>