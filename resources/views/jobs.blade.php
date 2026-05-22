<x-layout :links="$links">

@if(isset($job))

    <h1>{{ $job['title'] }}</h1>
    <p><strong>Salary:</strong> {{ $job['salary'] }}</p>
    <p>{{ $job['description'] }}</p>

    <br>
    <a href="/jobs">Back to Jobs</a>

@elseif(isset($jobs))

    <h1>Available Jobs</h1>

    @foreach($jobs as $id => $jobItem)
        <div>
            <a href="/jobs/{{ $id }}">
                {{ $jobItem['title'] }}
            </a>
        </div>
    @endforeach

@endif

</x-layout>