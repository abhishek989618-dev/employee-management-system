@extends('layouts.app')

@section('content')

<div class="container">

<h2>Create Profile</h2>

<form method="POST"
      action="{{ route('profile.store') }}"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Full Name</label>
        <input type="text"
               name="full_name"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email"
               name="email"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text"
               name="phone"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Date Of Birth</label>
        <input type="date"
               name="dob"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Gender</label>

        <select name="gender"
                class="form-control">

            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>

        </select>
    </div>

    <div class="mb-3">
        <label>Address Line 1</label>
        <input type="text"
               name="address_line_1"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Address Line 2</label>
        <input type="text"
               name="address_line_2"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>City</label>
        <input type="text"
               name="city"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>State</label>
        <input type="text"
               name="state"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Pincode</label>
        <input type="text"
               name="pincode"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Country</label>
        <input type="text"
               name="country"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Profile Photo</label>
        <input type="file"
               name="profile_photo"
               class="form-control">
    </div>

    <button class="btn btn-primary">
        Save Profile
    </button>

</form>

</div>

@endsection