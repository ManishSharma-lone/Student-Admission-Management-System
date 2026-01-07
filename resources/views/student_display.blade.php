@extends('layout')
@section('title')
Students
@endsection
@section('myblock')
<div class="container py-5">
    <div class="row">
        <div class="col mx-auto">
            <h3 class="text-center">Available List Of Students</h3>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>Class</th>
                        <th>Email</th>
                        <th>Admission Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $s)
                    <tr>
                        <td>{{$s->id}}</td>
                        <td>{{$s->name}}</td>
                        <td>{{$s['dob']}}</td>
                        <td>{{$s['class']}}</td>
                        <td>{{$s['email']}}</td>
                        <td>{{$s['admission_date']}}</td>
                        <td>
                            <a href="/edit/{{$s->id}}" class="btn btn-sm btn-info">Update</a>
                            <a href="/delete/{{$s->id}}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection