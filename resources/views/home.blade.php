@extends('layout')
@section('title')
home
@endsection

@section('myblock')
<h1 class="text-center">Welcome Student</h1>
<div>
    <p>
        A Student Admission Management System (AMS) is a modern digital platform that helps schools automate and manage the complete admission workflow. It handles everything from initial student inquiries to final enrollment, reducing manual paperwork and ensuring faster, more accurate processing. By centralizing data, the system improves communication, saves time, and offers a more organized experience for both staff and applicants.
        A student is a learner registered in an educational institution to gain academic knowledge, practical skills, and personal growth. Schools maintain important details such as the student’s name, date of birth, class level, and guardian information to ensure proper record management. Additional information like contact numbers, residential address, previous academic history, and admission date helps institutions track progress, maintain communication, and support students effectively throughout their educational journey.
    </p>
</div>

<section>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card" style="width: 18rem;">
                    <img class="card-img-top" src="{{ asset('images/pic1.jpg') }}" alt="Student Image">
                </div>
            </div>
        </div>

        <a href="/display" class="btn btn-info mt-2" style="border-radius:20px">Get Started</a>
    </div>
</section>
@endsection
