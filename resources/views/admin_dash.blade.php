@extends('layouts.admin_header')
@section('content')
<div class="main-content">
      <!-- //action wasn't added to the form-->
      <form method="POST" action="" enctype="multipart/form-data" class="add_course_form actions-main2 ">
        @csrf
        <div class="actions-main">
          <a href="{{ route('courses_action_view') }}">Courses actions</a>
          <a href="{{route('user_action_view')}}">user actions</a>
        </div>
      </form>
    </div>
@endsection
