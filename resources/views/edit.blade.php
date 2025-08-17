@extends('layouts.admin_header')
@section('addedstyle')
<link rel="stylesheet" href="{{asset('css/choose_role.css')}}">
@endsection
@section('content')
<div class="main-content">


  
       <div class="main-content">
      <form method="POST" action="{{route('update',$students->id)}}" enctype="multipart/form-data" class="add_course_form1" novalidate>
        @csrf
        
          @method('PUT')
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
              value="{{$students->full_name}}"
              placeholder="Enter your full name"
              class="form-input"
              />
          </div>
          <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input
              type="text"
              id="username"
              name="username"
               value="{{$students->username}}"
              placeholder="Choose a username"
              class="form-input"
              />
          </div>
        </div>
        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
             value="{{$students->email}}"
            placeholder="Enter your email"
            class="form-input"
            />
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input
              type="tel"
              id="phone"
              value="{{$students->phone}}"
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
               value="{{$students->date_of_birth}}"
              class="form-input"
              />
          </div>
        </div>
<div class="form-group">
    <label for="country" class="form-label">Country</label>
    <select id="country" name="country" class="form-input">
        <option value="" hidden>Select your country</option>
        <option value="DZ" {{ $students->country == 'DZ' ? 'selected' : '' }}>Algeria</option>
        <option value="BH" {{ $students->country == 'BH' ? 'selected' : '' }}>Bahrain</option>
        <option value="KM" {{ $students->country == 'KM' ? 'selected' : '' }}>Comoros</option>
        <option value="DJ" {{ $students->country == 'DJ' ? 'selected' : '' }}>Djibouti</option>
        <option value="EG" {{ $students->country == 'EG' ? 'selected' : '' }}>Egypt</option>
        <option value="IQ" {{ $students->country == 'IQ' ? 'selected' : '' }}>Iraq</option>
        <option value="JO" {{ $students->country == 'JO' ? 'selected' : '' }}>Jordan</option>
        <option value="KW" {{ $students->country == 'KW' ? 'selected' : '' }}>Kuwait</option>
        <option value="LB" {{ $students->country == 'LB' ? 'selected' : '' }}>Lebanon</option>
        <option value="LY" {{ $students->country == 'LY' ? 'selected' : '' }}>Libya</option>
        <option value="MR" {{ $students->country == 'MR' ? 'selected' : '' }}>Mauritania</option>
        <option value="MA" {{ $students->country == 'MA' ? 'selected' : '' }}>Morocco</option>
        <option value="OM" {{ $students->country == 'OM' ? 'selected' : '' }}>Oman</option>
        <option value="PS" {{ $students->country == 'PS' ? 'selected' : '' }}>Palestine</option>
        <option value="QA" {{ $students->country == 'QA' ? 'selected' : '' }}>Qatar</option>
        <option value="SA" {{ $students->country == 'SA' ? 'selected' : '' }}>Saudi Arabia</option>
        <option value="SO" {{ $students->country == 'SO' ? 'selected' : '' }}>Somalia</option>
        <option value="SD" {{ $students->country == 'SD' ? 'selected' : '' }}>Sudan</option>
        <option value="SY" {{ $students->country == 'SY' ? 'selected' : '' }}>Syria</option>
        <option value="TN" {{ $students->country == 'TN' ? 'selected' : '' }}>Tunisia</option>
        <option value="AE" {{ $students->country == 'AE' ? 'selected' : '' }}>United Arab Emirates</option>
        <option value="YE" {{ $students->country == 'YE' ? 'selected' : '' }}>Yemen</option>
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
              />
          </div>
          <!--needs to be dited to match the database-->
          <div class="choose_role">
    <label class="title">Position</label>

    <label class="radio-option">
        <input name="role" type="radio" value="admin"{{ $students->role == 'admin' ? 'checked' : '' }}>
        Admin
    </label>

    <label class="radio-option">
        <input name="role" type="radio" value="user"{{ $students->role == 'user' ? 'checked' : '' }}>
        User
    </label>
</div>

          <button type="submit" class="add_user_submit">Edit</button>

      </form>
    </div>
</div>
@endsection

