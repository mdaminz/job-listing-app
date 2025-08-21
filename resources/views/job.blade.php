<x-layout>
    <x-slot:heading>
        Job
    </x-slot:heading>

    <h2 style="font-weight: bold">{{$job['title']}}</h2>
    <p>This job pays you {{$job['salary']}}</p>
</x-layout>