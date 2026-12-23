<x-app-layout>
    <div class="max-w-6xl mx-auto my-8 px-4">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">My Job Applications</h2>
                <p class="text-sm text-gray-500">{{ $applications->count() }} job(s) found</p>
            </div>
            <a href="{{ route('applications.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md">+ Add Job</a>
        </div>

        <form method="GET" action="{{ route('applications.index') }}" class="flex flex-wrap items-center gap-3 p-4 mb-4 bg-white border border-gray-200 rounded-lg">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Company or job title" class="border-gray-300 rounded-md text-sm">

            <select name="status" class="border-gray-300 rounded-md text-sm">
                <option value="">All Status</option>
                @foreach (['applied', 'interview', 'offer', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md">Search</button>
            <a href="{{ route('applications.index') }}" class="text-sm text-gray-500">Clear</a>
        </form>

        <div class="bg-white border border-gray-200 rounded-lg overflow-x-auto">
            <table class="w-full text-left text-sm">
                <tr class="bg-gray-50 text-gray-500 border-b border-gray-200">
                    <th class="p-3">Company</th>
                    <th class="p-3">Job Title</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Applied Date</th>
                    <th class="p-3">Action</th>
                </tr>

                @forelse ($applications as $application)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="p-3 font-medium text-gray-800">
                            {{ $application->company_name }}
                            <p class="text-xs font-normal text-gray-400">{{ $application->location }}</p>
                        </td>
                        <td class="p-3 text-gray-600">{{ $application->job_title }}</td>
                        <td class="p-3">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ [
                                'applied' => 'bg-blue-50 text-blue-700',
                                'interview' => 'bg-amber-50 text-amber-700',
                                'offer' => 'bg-green-50 text-green-700',
                                'rejected' => 'bg-rose-50 text-rose-700',
                            ][$application->status] }}">{{ ucfirst($application->status) }}</span>
                        </td>
                        <td class="p-3 text-gray-600">{{ \Carbon\Carbon::parse($application->applied_date)->format('d M Y') }}</td>
                        <td class="p-3">
                            <a href="{{ route('applications.edit', $application) }}" class="text-indigo-600">Edit</a>

                            <form method="POST" action="{{ route('applications.destroy', $application) }}" class="inline" onsubmit="return confirm('Delete this job?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 ml-3">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-6 text-center text-gray-500" colspan="5">No jobs found.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>
</x-app-layout>