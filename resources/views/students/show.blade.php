<x-layout>

    <h1> Detail Page </h1>
    <p>{{$student->name}}</p>
    <p>{{$student->address}}</p>
<div class="text-center m-2">
    <a href="{{route('students.edit' , $student->id)}}" class="btn btn-secondary">Update</a>
    <a href="{{route('students.delete' , $student->id)}}" class="btn btn-danger">Delete</a>
</div>
</x-layout>