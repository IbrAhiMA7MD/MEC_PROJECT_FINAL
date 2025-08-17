@extends('layouts.admin_header')
@section('addedstyle')
<link rel="stylesheet" href="{{asset('css/stud_table.css')}}">

@endsection

@section('content')
<div class="table_view">
   <h3>All Students</h3>
<table class="table_design">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full name</th>
            <th>Username</th>
            <th>Profile picture</th>
            <th>Email</th>
            <th>Phone</th>
            <th>role</th>
             <th>actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
         @if($student->role=='admin')
         <tr>
            <td>{{$student->id}}</td>
            <td>{{$student->full_name}}</td>
            <td>{{$student->username}}</td>
            <!--لينك صوؤة البروفايل مش محطوط علشان الباثز مختلفه-->
            {{-- <td><img src="{{asset('image/' . $student->profile_picture) }}"></td> --}}
              @if ($student->profile_picture)
              <td><img src="{{ asset('storage/' . $student->profile_picture) . '?v=' . time() }}" alt="Profile Picture" class="personal-image"></td>
               @else
            <td><img src="{{ asset('image/default-avatar.png') }}" alt="Profile Picture" class="personal-image"></td>
              @endif
            <!--لينك صوؤة البروفايل مش محطوط علشان الباثز مختلفه-->
            <td>{{$student->email}}</td>
            <td>{{$student->phone}}</td>
            <td>{{$student->role}}</td>
             <td>
         <a href="{{route('show',$student->id)}}" class="show-btn">Show</a>
         <a href="{{route('edit',$student->id)}}" class="edit-btn">Edit</a>
        <form action="{{route('destroy',$student->id)}}" method="post" class="d-inline">
        @csrf
        @method('delete')
         <input type="submit" value="Delete" class="delete-btn">
         </form>
         </td>
        </tr>
        @endif
        @endforeach
    </tbody>


      <div class="add-user-container">
    <a href="{{ route('create') }}" class="add-user-btn">Add user</a>
      </div>
</div>
@endsection

