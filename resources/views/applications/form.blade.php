<x-app-layout>
    <div class="max-w-xl mx-auto my-8 p-6 bg-white rounded shadow">
        <h2 class="text-xl font-bold mb-4">{{ $application->exists ? 'Edit Job' : 'Add Job' }}</h2>

        @foreach ($errors->all() as $error)
            <p class="text-red-600">{{ $error }}</p>
        @endforeach

        <form method="POST" action="{{ $application->exists ? route('applications.update', $application) : route('applications.store') }}">
            @csrf
            @if ($application->exists)
                @method('PUT')
            @endif

            @foreach (['company_name' => 'text', 'job_title' => 'text', 'location' => 'text', 'job_link' => 'url', 'applied_date' => 'date', 'interview_date' => 'date'] as $name => $type)
                <label class="block">{{ ucwords(str_replace('_', ' ', $name)) }}</label>
                <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $application->$name) }}" class="w-full border-gray-300 rounded mb-3">
            @endforeach

            <label class="block">Status</label>
            <select name="status" class="w-full border-gray-300 rounded mb-3">
                @foreach (['applied', 'interview', 'offer', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $application->status) == $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>

            <label class="block">Notes</label>
            <textarea name="notes" class="w-full border-gray-300 rounded mb-3">{{ old('notes', $application->notes) }}</textarea>

            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Save</button>
        </form>
    </div>
</x-app-layout>