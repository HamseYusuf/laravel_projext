<x-layout>

    <h1 class="red"> About  page </h1>

    @foreach ($students as $student)

    <h3>Name: {{$student['name']}}</h3>
    <h3> Address: {{$student['address']}}</h3>
    <h3>Age {{$student['age']}}</h3>
        
    @endforeach
  <img src="{{ asset('images/image.png')}}" alt="">
    
</x-layout>