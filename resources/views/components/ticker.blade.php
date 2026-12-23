@php
    $tickerJobs = \App\Models\JobApplication::where('user_id', auth()->id())->latest()->take(10)->get();
@endphp

<style>
    .ticker { overflow: hidden; white-space: nowrap; background: #eef2ff; color: #4338ca; padding: 10px 0; }
    .ticker span { display: inline-block; padding-left: 100%; animation: ticker 25s linear infinite; }
    .ticker:hover span { animation-play-state: paused; }
    @keyframes ticker { to { transform: translateX(-100%); } }
</style>

<div class="ticker">
    <span>
        @forelse ($tickerJobs as $job)
            💼 {{ $job->company_name }} | {{ $job->job_title }} | {{ ucfirst($job->status) }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        @empty
            🚀 Add your first job and start tracking!
        @endforelse
    </span>
</div>