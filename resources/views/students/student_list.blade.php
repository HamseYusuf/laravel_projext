<x-layout>

    @foreach ($students as $student)
        <p>Name : {{ $student->name}}</p>
        <p>Address: {{$student->address}}</p>
        <a href="{{route('students.show' , $student->id)}}" class="btn btn-sm btn-primary">Read More...</a>
    @endforeach

</x-layout>