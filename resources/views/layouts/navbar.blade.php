<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{csrf_token()}}">
    <link href="{{asset('css/style.css')}}" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{$title}}</title>
</head>

<body>
    <div class="bar">
        <nav class="nav-bar container">
            <div class="logo"><a href="{{route('home')}}"><img id="img-logo" src="{{asset('img/opaia-logo-CLBjPFh0.png')}}" width="220" alt="logo"></a></div>
            <div class="nav-links">
                <ul class="nav-link">
                    <a href="{{route('home')}}" class="op-link {{$h}}"><li>Home
                        <div class="line-1"></div>
                    </li></a>
                    <a class="op-link {{$ab}}" href="{{route('about')}}"><li>About
                        <div class="line-1"></div>
                        </li>
                    </a>
                    <a class="op-link {{$b}}" href="{{route('business')}}"><li >Business Units
                        <div class="line-1"></div></li>
                    </a>
                    <a class="op-link {{$j}}" href="{{route('job')}}"><li >Job Oportunities
                        <div class="line-1"></div></li>
                    </a>
                    <a class="op-link  {{$e}}" href="{{route('esg')}}"><li >ESG
                        <div class="line-1"></div></li>
                    </a>
                    <a class="op-link {{$m}}" href="{{route('media')}}"><li >News & Media
                        <div class="line-1"></div></li>
                    </a>
                    <a class="op-link {{$c}}" href="{{route('contact')}}"><li >Contact
                        <div class="line-1"></div></li>
                    </a>
                </ul>
                <div class="nav-mobile">
                    <div class="btn-select" id="btn-select">
                        <img src="{{asset('img/icon/icons8_globe_100px.png')}}" width="20" id="icon-globe">
                        <a id="lang-selected">EN</a>
                        <div class="langs">
                            <a class="lang-op">EN</a>
                            <a class="lang-op">PT</a>
                            <a class="lang-op">FR</a>
                        </div>
                    </div>

                    <div id="btn-menu">
                        <img id="btn-icon" src="{{asset('img/icon/icons8-menu.svg')}}" width="30">
                    </div>
                </div>
            </div>
        </nav>
    </div>

    @yield('section')

    <footer>
        <div class="container">
            <div>
                <img src="{{asset('img/opaia-logo-CLBjPFh0.png')}}" width="150">
                <h4>Who We Are</h4>
                <div class="line"></div>
                <p>2026 Opaia Group All rights reserved</p>
            </div>
            <div>
                <h4>OUR BUSINESS</h4>
                <ul>
                    <li><a href="{{route('business.fert')}}">Fertilizer</a></li>
                    <li><a href="{{route('business.motor')}}">Motors</a></li>
                    <li><a href="{{route('business.construction')}}">Engineering and Construction</a></li>
                    <li><a href="{{route('business.mining')}}">Mining</a></li>
                    <li><a href="{{route('business.finance')}}">Finance</a></li>
                </ul>
            </div>
            <div>
                <h4>COMPANY</h4>
                <ul>
                    <li><a href="{{route('about')}}">About</a></li>
                    <li><a href="{{route('job')}}">Job Oportunities</a></li>
                    <li><a href="{{route('esg')}}">ESG</a></li>
                    <li><a href="{{route('media')}}">News & Media</a></li>
                    <li><a href="{{route('contact')}}">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bar">
            <h5>2026 Opaia Group</h5>|
            <h5>Cookie Policy</h5>|
            <h5>Privacy Policy</h5>|
            <h5>Cookie Settings</h5>
        </div>

    </footer>

    <script src="{{asset('js/script.js')}}"></script>

    <script>
        let bar = document.getElementsByClassName('bar')[0];
        let logo = document.getElementById("img-logo");

        window.addEventListener('scroll', function() {
            if (window.scrollY > 5) {

                bar.style.height = "80px";
                bar.style.transition = "height ease-in 0.3s";
                bar.style.backgroundColor = "#03122bff";

                logo.style.width = "75%";
                logo.style.height = "75%";
                logo.style.transition = "width ease-in 0.3s, height ease-in 0.3s";
            }

            if (window.scrollY < 5) {
                bar.style.height = "90px";
                bar.style.transition = "height ease-out 0.3s";
                bar.style.backgroundColor = "transparent";

                logo.style.width = "100%";
                logo.style.height = "100%";
                logo.style.transition = "width ease-out 0.3s, height ease-out 0.3s";
            }
        });


        // Bottom menu
        let btn_menu = document.getElementById('btn-menu');
        let nav_link = document.getElementsByClassName('nav-link')[0];
        let icon_btn = document.getElementById('btn-icon');
        let ctrl = true;
        btn_menu.addEventListener('click', function() {


            if (ctrl) {
                icon_btn.src = "/img/icon/icons8-close.svg";
                icon_btn.width = "30";
                ctrl = false;

                nav_link.style.display = "block";
            } else {
                icon_btn.src = "/img/icon/icons8-menu.svg";
                icon_btn.width = "30";
                ctrl = true;

                nav_link.style.display = "none";
            }

        }, false);
    </script>

</body>

</html>