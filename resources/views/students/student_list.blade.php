<x-layout>

    @foreach ($students as $student)
        <p>Name : {{ $student->name}}</p>
        <p>Address: {{$student->address}}</p>
    @endforeach

</x-layout>