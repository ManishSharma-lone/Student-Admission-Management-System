@extends('layout')

@section('title')
Add Student
@endsection

@section('myblock')
<div class="container py-5 border">
    <div class="row">
        <div class="col-md-6 mx-auto border p-4 rounded shadow-sm">
            <h3 class="text-center">Add A Student</h3>
            <p class="text-center">{{ $msg }}</p>

            <form action="/add" method="post" id="studentForm" onsubmit=" validate(event)">
                @csrf

                <div class="mb-3">
                    <label class="form-label  w-bold">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control">
                    <label class="error text-danger" id="nameerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" id="dob" class="form-control">
                    <label class="error text-danger" id="doberror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label><br>
                    <input type="radio" name="gender" id="male" value="Male">
                    <label for="male">Male</label>

                    <input type="radio" name="gender" id="female" value="Female" class="ms-3">
                    <label for="female">Female</label>
                    <br>
                    <label class="error text-danger" id="gendererror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Class</label>
                    <input type="number" name="class" id="class" class="form-control">
                    <label class="error text-danger" id="classerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Parent Name</label>
                    <input type="text" name="pname" id="pname" class="form-control">
                    <label class="error text-danger" id="pnameerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mobile Number</label>
                    <input type="number" name="mobile" id="mobile" class="form-control">
                    <label class="error text-danger" id="mobileerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control">
                    <label class="error text-danger" id="emailerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="address" rows="3" class="form-control"></textarea>
                    <label class="error text-danger" id="addresserror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Previous School</label>
                    <input type="text" name="pschool" id="pschool" class="form-control">
                     <label class="error text-danger" id="pschoolerror"></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Admission Date</label>
                    <input type="date" name="admission_date" id="admission_date" class="form-control">
                    <label class="error text-danger" id="admissionerror"></label>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-info btn-lg rounded">Add Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/validate.js') }}"></script>

@endsection
