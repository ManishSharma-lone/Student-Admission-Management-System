<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function index()
    {
      $contactdetails = [
    'mobile' => 9876543210,
    'email' => 'info@greenschool.edu',
    'address' => 'Kharavel Nagar, Bhubaneswar, Odisha, India'
];

        return view('contact', compact('contactdetails'));
    }
}
