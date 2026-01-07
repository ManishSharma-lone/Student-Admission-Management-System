@extends('layout')

@section('title')
Update Student
@endsection

@section('myblock')
<div class="container py-5 border">
    <div class="row">
        <div class="col-md-6 mx-auto border p-4 rounded shadow-sm">
            <h3 class="text-center">Update A Student</h3>
            <p class="text-center">{{ $msg }}</p>

            @isset($stud)
            <form action="{{ url('/edit/'.$stud->id) }}" method="post" id="studentForm" onsubmit="return validate(event)">
                @csrf

                <div class="mb-3">
                    <label class="form-label w-bold">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ $stud->name }}" class="form-control">
                    <label class="error text-danger" id="nameerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" id="dob" value="{{ $stud->dob }}" class="form-control">
                    <label class="error text-danger" id="doberror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label><br>
                    <input type="radio" name="gender" id="male" value="Male" @checked($stud->gender === 'Male')>
                    <label for="male">Male</label>

                    <input type="radio" name="gender" id="female" value="Female" class="ms-3" @checked($stud->gender === 'Female')>
                    <label for="female">Female</label>
                    <br>
                    <label class="error text-danger" id="gendererror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Class</label>
                    <input type="number" name="class" id="class" value="{{ $stud->class }}" class="form-control">
                    <label class="error text-danger" id="classerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Parent Name</label>
                    <input type="text" name="pname" id="pname" value="{{ $stud->pname }}" class="form-control">
                    <label class="error text-danger" id="pnameerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mobile Number</label>
                    <input type="number" name="mobile" id="mobile" value="{{ $stud->mobile }}" class="form-control">
                    <label class="error text-danger" id="mobileerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="{{ $stud->email }}" class="form-control">
                    <label class="error text-danger" id="emailerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="address" rows="3" class="form-control">{{ $stud->address }}</textarea>
                    <label class="error text-danger" id="addresserror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Previous School</label>
                    <input type="text" name="pschool" id="pschool" value="{{ $stud->pschool }}" class="form-control">
                    <label class="error text-danger" id="pschoolerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Admission Date</label>
                    <input type="date" name="admission_date" id="admission_date" value="{{ $stud->admission_date }}" class="form-control">
                    <label class="error text-danger" id="admissionerror"></label>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-info btn-lg rounded">Update Student</button>
                </div>

            </form>
            @endisset
        </div>
    </div>
</div>

<script src="{{ asset('js/validate.js') }}"></script>

@endsection
