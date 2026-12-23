<x-app-layout>
    <div class="max-w-5xl mx-auto my-8 p-6 bg-white rounded shadow">
        <h2 class="text-xl font-bold mb-4">My Job Applications</h2>

        <a href="{{ route('applications.create') }}" class="underline text-blue-600">+ Add Job</a>
        <form method="GET" action="{{ route('applications.index') }}" class="mt-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Company or job title" class="border-gray-300 rounded">

            <select name="status" class="border-gray-300 rounded">
                <option value="">All Status</option>
                @foreach (['applied', 'interview', 'offer', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Search</button>
            <a href="{{ route('applications.index') }}" class="underline ml-2">Clear</a>
        </form>

        <table class="w-full mt-4 text-left">
            <tr class="border-b">
                <th class="p-2">Company</th>
                <th class="p-2">Job Title</th>
                <th class="p-2">Status</th>
                <th class="p-2">Applied Date</th>
                <th class="p-2">Action</th>
            </tr>

            @forelse ($applications as $application)
                <tr class="border-b">
                    <td class="p-2">{{ $application->company_name }}</td>
                    <td class="p-2">{{ $application->job_title }}</td>
                    <td class="p-2">{{ ucfirst($application->status) }}</td>
                    <td class="p-2">{{ $application->applied_date }}</td>
                    <td class="p-2">
                        <a href="{{ route('applications.edit', $application) }}" class="underline text-blue-600">Edit</a>

                        <form method="POST" action="{{ route('applications.destroy', $application) }}" class="inline" onsubmit="return confirm('Delete this job?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="underline text-red-600 ml-3">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="p-2" colspan="5">No jobs added yet.</td>
                </tr>
            @endforelse
        </table>
    </div>
</x-app-layout>