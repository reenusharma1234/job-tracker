<x-app-layout>
    <div class="max-w-6xl mx-auto my-8 px-4">
        <div style="position: relative; overflow: hidden; height: 280px; border-radius: 12px;">
            <video autoplay muted loop playsinline style="width: 100%; height: 100%; object-fit: cover;">
                <source src="{{ asset('job.mp4') }}" type="video/mp4">
            </video>
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(30, 27, 75, 0.55); display: flex; flex-direction: column; align-items: center; justify-content: center; color: #ffffff;">
                <h2 style="font-size: 2.5rem; font-weight: 600;">Interview Tips</h2>
                <p>Prepare well and stay confident.</p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-4 mt-6">
            @foreach ([
                '🏢 Research' => 'Read about the company and the job role.',
                '🗣️ Introduction' => 'Practise a one minute introduction about yourself.',
                '💻 Projects' => 'Explain your project, your role and one problem you solved.',
                '📄 Resume' => 'Be ready to answer anything written in your resume.',
                '❓ Questions' => 'Keep two questions ready to ask the interviewer.',
                '⏰ Be on time' => 'Join or reach ten minutes early.',
            ] as $title => $tip)
                <div class="p-5 bg-white border border-gray-200 rounded-lg">
                    <h3 class="font-semibold text-indigo-700 mb-2">{{ $title }}</h3>
                    <p class="text-sm text-gray-600">{{ $tip }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>