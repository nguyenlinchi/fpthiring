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



    <style>
        /* CSS tùy chỉnh viết trực tiếp vào đây */
        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <section id="sidebar">
        <a href="#" class="brand" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
            <img src="front/img/logohandmade.jpg"alt="Logo Handmade" class="responsive-logo" style="width: 80px; height: auto; border-radius: 50%; margin-bottom: 10px;">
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
        <li class="{{ request()->is('admin/order*') ? 'active' : '' }}">
            <a href="./admin/order">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Quản lý hồ sơ ứng tuyển</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/product*') ? 'active' : '' }}">
            <a href="./admin/product">
                <i class="fa-solid fa-cube"></i>
                <span>Quản lý số lượng công việc</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/category*') ? 'active' : '' }}">
            <a href="./admin/category">
                <i class="fa-solid fa-th-list"></i>
                <span>Quản lý bình luận</span>
            </a>
        </li>

            <ul class="side-menu">
             <li>
                    <a href="#">
                        <i class="fa-solid fa-gear"></i>
                        <span>Cài đặt</span>
                    </a>
                </li>
                <li>
                    <a href="./account/logout"><i class="fa-solid fa-right-from-bracket" style="color: red;"></i>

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
                    <a href="./account/logout" class="login-panel">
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