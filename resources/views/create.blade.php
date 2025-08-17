@extends('layouts.admin_header')
@section('addedstyle')
<link rel="stylesheet" href="{{asset('css/choose_role.css')}}">
@endsection
@section('content')
<div class="main-content">


  
       <div class="main-content">
        <!--action="route('admin.students.store')"-->
      <form method="POST" action="{{route('store')}}" enctype="multipart/form-data" class="add_course_form1" novalidate>
        @csrf
        @if($errors->any())
        <div class="error-messages" style="
            background-color: #ffe5e5;
            border: 1px solid #ff4d4d;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            color: #b30000;
            font-size: 14px;
        ">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

        <div class="form-row">
          <div class="form-group">
            <label for="fullname" class="form-label">Full Name</label>
            <input
              type="text"
              id="fullname"
              name="full_name"
              value="{{old("full_name")}}"
              placeholder="Enter your full name"
              class="form-input"
              required />
          </div>
          <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input
              type="text"
              id="username"
              name="username"
              value="{{old("username")}}"
              placeholder="Choose a username"
              class="form-input"
              required />
          </div>
        </div>
        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            value="{{old("email")}}"
            placeholder="Enter your email"
            class="form-input"
            required />
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input
              type="tel"
              id="phone"
              value="{{old("phone")}}"
              name="phone"
              placeholder="Enter your phone number"
              class="form-input"
              />
          </div>
          <div class="form-group">
            <label for="dob" class="form-label">Date of Birth</label>
            <input
              type="date"
              id="dob"
              name="date_of_birth"
              value="{{old("date_of_birth")}}"
              class="form-input"
              required />
          </div>
        </div>

        <div class="form-group">
          <label for="country" class="form-label">Country</label>
          <select id="country" name="country" class="form-input" required>
            <option value="" hidden>Select your country</option>
            <option value="DZ">Algeria</option>
            <option value="BH">Bahrain</option>
            <option value="KM">Comoros</option>
            <option value="DJ">Djibouti</option>
            <option value="EG">Egypt</option>
            <option value="IQ">Iraq</option>
            <option value="JO">Jordan</option>
            <option value="KW">Kuwait</option>
            <option value="LB">Lebanon</option>
            <option value="LY">Libya</option>
            <option value="MR">Mauritania</option>
            <option value="MA">Morocco</option>
            <option value="OM">Oman</option>
            <option value="PS">Palestine</option>
            <option value="QA">Qatar</option>
            <option value="SA">Saudi Arabia</option>
            <option value="SO">Somalia</option>
            <option value="SD">Sudan</option>
            <option value="SY">Syria</option>
            <option value="TN">Tunisia</option>
            <option value="AE">United Arab Emirates</option>
            <option value="YE">Yemen</option>
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="Create a password"
              class="form-input"
              required />
          </div>
          <!--needs to be dited to match the database-->
          <div class="choose_role">
    <label class="title">Position</label>

    <label class="radio-option">
        <input name="role" type="radio" value="admin">
        Admin
    </label>

    <label class="radio-option">
        <input name="role" type="radio" value="user">
        User
    </label>
</div>

          <button type="submit" class="add_user_submit">Add</button>

      </form>
    </div>
</div>
@endsection

