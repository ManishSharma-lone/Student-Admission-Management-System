@extends('layout')
@section('title')
contact us
@endsection
@section('myblock')
<div class="container my-5">
    <h1 class="text-center mb-4">Contact Us</h1>

    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3 text-center text-info">Get in Touch</h4>
                <p><strong>Mobile:</strong> {{ $contactdetails['mobile'] }}</p>
                <p><strong>Email:</strong> {{ $contactdetails['email'] }}</a></p>
                <p><strong>Address:</strong> {{ $contactdetails['address'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection