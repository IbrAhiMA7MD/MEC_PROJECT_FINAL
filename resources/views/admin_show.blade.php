<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>User Details</title>
  <link rel="stylesheet" href="{{ asset('/courses/assets/css/style.css') }}">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .main-content {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      padding: 32px;
      margin: 32px auto;
      max-width: 600px;
      text-align: center;
    }

    .main-content img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 16px;
      border: 2px solid #eee;

    }

    .main-content h3 {
      font-size: 1.5rem;
    }

    .main-content h2 {
      margin: 12px 0 8px;
      font-size: 1.6em;
      color: #333;
    }

    .main-content p {
      margin: 6px 0;
      color: #666;
      font-size: 1.1em;
    }

    .main-content a {
      display: inline-block;
      margin-top: 24px;
      padding: 8px 24px;
      background: #0056b3;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.2s;
    }

    .main-content a:hover {
      background: #007bff;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <header class="header">
    <div class="container">
      <div class="logo">
        <a href="#">
          <img src="{{ asset('/courses/image/logo page.svg') }}" alt="Platform Logo" />
        </a>
        <span>User Profile</span>
      </div>
    </div>
  </header>

  <!-- Side Bar -->
  <div class="main-layout">
    <div class="side_bar">
      <header class="side_bar-header">
        <img src="{{ asset('/image/laravel.jpg') }}" alt="" class="personal-image">
        <button class="user_image" id="toggleSidebar">
          <a href="#"><img class="menu-item collapsible" src="{{ asset('/courses/image/side_bar.jpg') }}" alt="side bar"></a>
        </button>
      </header>

      <div class="submenu">
        <ul class="menu-list">
          <li>
            <img style="width:40px" src="{{ asset('/courses/image/home.png') }}">
            <a href="{{ route('admin_dash') }}" class="active">Main</a>
          </li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" class="log-out" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log out
                            </a>
                        </form>
          </li>
        </ul>
      </div>
    </div>
    <!-- Main Content -->
    <div class="main-content">
      <h3>User Details</h3>
      <div>
       <img src="{{ asset('uploads/' . $user->image) }}" alt="User Image" style="width:150px; height:150px;">

        <h2>{{ $user->name }}</h2>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Username:</strong> {{ $user->username }}</p>
        <p><strong>Phone:</strong> {{ $user->phone }}</p>
      </div>
      <br><br>
      <a href="{{ route('user_action_view') }}">Back to All Users</a>
    </div>
    <!-- JavaScript -->
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const toggleBtn = document.getElementById("toggleSidebar");
        const sidebar = document.querySelector(".side_bar");

        toggleBtn.addEventListener("click", function() {
          sidebar.classList.toggle("collapsed");
        });
      });
    </script>



</body>

</html>
