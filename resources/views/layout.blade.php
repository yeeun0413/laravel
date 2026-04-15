<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="/public/resource/public/vendor/bootstrap-5.2.0-dist/css/bootstrap.css">
    <link rel="stylesheet" href="/public/resource/public/vendor/fontawesome-free-6.4.0-web/css/all.css">
    <link rel="stylesheet" href="/public/resource/public/css/style.css">
</head>
<body>
<header id="header">
    <div class="wrapper container shadow d-flex justify-content-center align-items-center justify-content-between px-4">
        <a href="{{route('index')}}">
            <div class="main-logo"></div>
        </a>
        <div class="d-flex justify-content-between fw-bold" style="width: 600px">
            <a class="head-a">INFORMATION</a>
            <a class="head-a">STATISTICS</a>
            <a href="{{route('reservaiton.index')}}" class="head-a">RESERVATION</a>
            <a href="{{route('godds.index')}}" class="head-a">GOODS</a>
        </div>
        <div class="login-btn d-flex gap-3">
            <a href="{{route('user.loginPage')}}" class="btn btn-warning rounded-pill text text-white">로그인</a>
            <a href="{{route('user.loginPage')}}" class="btn btn-warning rounded-pill text text-white">회원가입</a>
        </div>
    </div>
</header>

<footer id="footer" style="width: 1920px;">
    <div class="bg">
        <div class="foot-bg">
            <div class="container text-white">
                <div class="d-flex align-items-center gap-5">
                    <div class="foot-logo"></div>
                    <div>
                        <div class="fw-bold">CONTACT INFORMATION</div>
                        <div class="d-flex justify-content-between mt-4" style="width: 750px;">
                            <div>Call: 142-3677</div>
                            <div>Email: help@skillsbaseballpark.com</div>
                            <div>Address: (12345) 서울특별서 중구 중북로 71</div>
                        </div>
                    </div>
                </div>
                <div class="copyright d-flex justify-content-center">
                    <div class="mt-3">Copyrightⓒ Skills baseball park. All rights reserved.</div>
                </div>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
