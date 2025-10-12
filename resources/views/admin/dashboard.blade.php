<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin handmade</title>
    <!-- Thẻ <link> phải nằm ngoài <style> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="dashboard/admin.css" rel="stylesheet">

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('dashboard/applications.css') }}">
    <link rel="stylesheet" href="{{ asset('dashboard/show.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* CSS tùy chỉnh viết trực tiếp vào đây */
        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <section id="sidebar">
        <a class="brand" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
            <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754274553/FPT_logo_2010.svg_joiycj.png"alt="Logo Handmade" class="responsive-logo" style="width: 120px; height: 120px; border-radius: 60%; margin-bottom: 10px;margin-top: 20px;">
            <span class="text">FPT Hiring</span>
        </a>
        
        
        <ul class="side-menu top">
        <li class="{{ request()->routeIs('admin.show') ? 'active' : '' }}">
                <a href="{{ route('admin.show') }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Thống kê</span>
                </a>
            </li>
        <li class="{{ request()->routeIs('post.create') ? 'active' : '' }}">
        <a href="{{ route('post.create') }}">
            <i class="fa-solid fa-user"></i>
            <span>Đăng bài</span>
        </a>
         </li>
         <li class="{{ request()->is('admin/posts*') ? 'active' : '' }}">
            <a href="{{ route('admin.posts.index') }}">
                <i class="fa-solid fa-file-lines"></i>
                <span>Quản lý bài đăng</span>
            </a>
        </li>

        <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <a href="{{ route('admin.users.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Quản lý người dùng</span>
            </a>
        </li>

        <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <a href="{{ route('admin.categories.index') }}">
                <i class="fa-solid fa-briefcase"></i>
                <span>Quản lý danh mục công việc</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/applications*') ? 'active' : '' }}">
            <a href="{{ route('admin.applications') }}">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Quản lý hồ sơ ứng tuyển</span>
            </a>
        </li>

        <li class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
            <a href="{{ route('admin.news.index') }}">
                <i class="fa-solid fa-newspaper"></i>
                <span>Quản lý tin tức</span>
            </a>
        </li>

        <li class="{{ request()->is('admin/comments*') ? 'active' : '' }}">
            <a href="{{ route('admin.comments.index') }}">
                <i class="fa-solid fa-comments"></i>
                <span>Quản lý bình luận</span>
            </a>
        </li>


            <ul class="side-menu">
                <li>
                    <a href="{{ route('logout') }}">
                        <i class="fa-solid fa-right-from-bracket" style="color: red;"></i>
                        <span style="color: red;">Đăng xuất</span>
                    </a>

                </li>
            </ul>
            
        </ul>
</section>

       
<section id="content">
		<nav>
			<i class="fa-solid fa-bars"></i>

			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="#" class="notification">
                <i class="fa-solid fa-bell"></i>				
                <span class="num">8</span>
			</a>
			<!-- <a href="#" class="profile">
				<img src="front/img/user/{{Auth::user()->avatar ?? 'defalt-avatar.jpg'}}">
			</a> -->
            @if(Auth::check())
                    <a href="{{ route('logout') }}" class="login-panel">
                    <i class="fa fa-user"></i>
                        {{Auth::user()->name}} 
                        </a>

                    @else
                        <a href="./account/login" class="login-panel">
                    <i class="fa fa-user"></i>Login
                        </a>
                    @endif
		</nav>
         @yield('content')
 </section>
 
    
 <script src="dashboard/admin.js"></script>
</body>
</html>