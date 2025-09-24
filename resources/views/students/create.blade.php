<x-layout>

    <h1> Student Create Form </h1>

    <div class="container">
        <div class="row flex justify-content-center">
            <div class="col-5">
                <form action="{{ route('students.store')}}" method="POST">
                    @csrf
                    <label for="" class="form-label">Student Name </label>
                    <input type="text" class="form-control" placeholder="Student Name " name="name">
                    <label for="" class="form-label">Address</label>
                    <input type="text" class="form-control" placeholder="Address" name='address'>
                    <input type="submit" value="Submit" class="form-control btn btn-secondary mt-2">
                </form>
            </div>
        </div>
    </div>

</x-layout>
