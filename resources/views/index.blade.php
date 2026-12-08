@extends('layouts.navbar')
@section('section')

<section class="header">
    <video autoplay muted loop playsinline class="video-bg">
        <source src="{{asset('video/hero-video.mp4')}}" type="video/mp4">
    </video>

    <div class="container">
        <div class="left">
            <h1>BUILDING AFRICA'S</h1>
            <div class="line"></div>
        </div>
        <div class="right">
            <h1>INDUSTRIAL FUTURE</h1>
            <div class="line"></div>
        </div>
    </div>
</section>

<section class="we-are">
    <div class="container">
        <div class="we-are-content">
            <h2>Who We Are</h2>

            <p>Founded in Angola in 2002, Opaia Group is a diversified African industrial group with a clear and ambitious purpose: to contribute to the long-term economic and industrial transformation of Africa.</p>
            <p>Since 2002 the Opaia Group has grown from entrepreneurial origins into a multinational platform operating across three continents and five strategic business sectors.</p>
            <p>What sets Opaia Group apart is not simply the breadth of its portfolio, but the nature of its ambition. Opaia Group builds businesses that create real industrial capacity: local manufacturing, reduced dependency on imports, strengthened food security, employment creation, technical skills development, and long-term economic self-sufficiency.</p>
            <p>Through disciplined investment, execution capability in complex and challenging environments, and a long-term vision of building African industrial champions, Opaia Group is actively participating in the structural transformation of the African continent.</p>
            <p>Opaia Group is a long-term industrial and economic development platform, built to serve Africa from within Africa.</p>
            <a href="{{route('about')}}"><button class="btn-we-are"><span>Who We Are</span> <img src="{{asset('img/icon/icons8_next_page_64px.png')}}" width="40"></button></a>
        </div>
        <div class="we-are-img">

            <div class="we-are-img-content">
                <div class="btn-prev" onclick="voltar()"><img src="{{asset('img/icon/icons8_back_64px.png')}}" width="20"></div>
                <div class="btn-next" onclick="avancar()"><img src="{{asset('img/icon/icons8_forward_64px.png')}}" width="20"></div>
                <div class="caroussel">
                    <div class="slides" id="slides">
                        <div class="slide">
                            <div class="icon-slide"><img src="{{asset('img/icon/icons8-chart-arrow-rise-96.png')}}" alt="icon" width="40"></div>
                            <h1>20+</h1>
                            <h4>YEARS OF GROWTH</h4>
                            <div class="line"></div>
                            <p>Two decades of delivering value, building partnerships, and driving sustainable impact.</p>
                        </div>
                        <div class="slide">
                            <div class="icon-slide"><img src="{{asset('img/icon/icons8-medal-64 (1).png')}}" alt="icon" width="40"></div>
                            <h1>5</h1>
                            <h4>BUSINESS UNITS</h4>
                            <div class="line"></div>
                            <p>Lorem ipsum dolor sit amet consectetur elit eveniet<br> maiores autem repellendus dicta!</p>
                        </div>
                        <div class="slide">
                            <div class="icon-slide"><img src="{{asset('img/icon/icons8-europe-50.png')}}" alt="icon" width="40"></div>
                            <h1>3</h1>
                            <h4>COUNTRIES</h4>
                            <div class="line"></div>
                            <p>Lorem ipsum dolor sit amet consectetur elit eveniet<br> maiores autem repellendus dicta!</p>
                        </div>
                        <div class="slide">
                            <div class="icon-slide"><img src="{{asset('img/icon/icons8-users-96 (1).png')}}" alt="icon" width="40"></div>
                            <h1>1000+</h1>
                            <h4>PROFISSIONALS</h4>
                            <div class="line"></div>
                            <p>Lorem ipsum dolor sit amet consectetur elit eveniet<br> maiores autem repellendus dicta!</p>
                        </div>
                    </div>
                </div>

                <div class="count-img">
                    <div class="points point-orange"></div>
                    <div class="points point"></div>
                    <div class="points point"></div>
                    <div class="points point"></div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Our Business -->
<section class="business">
    <div class="container">
        <div class="business-content">
            <h1>OUR BUSINESS</h1>
            <div class="line"></div>
            <p>Opaia Group operates through five Business Units, each representing a real industrial or strategic platform with substantial activities, measurable impact, and deep relevance to Africa’s development. Together, they form an integrated and reinforcing industrial ecosystem spanning fertilisers, automotive manufacturing, engineering and construction, mining, and structured finance.</p>
        </div>

        <div class="business-video">
            <div class="box-video">
                <div class="video">
                    <!-- <img src="{{asset('')}}" id="box-fundo"> -->
                    <!-- <div class="icon-play"><img src="{{asset('')}}"></div> -->
                    <video playsinline muted id="play-video" poster="img/bitmap.png">
                        <source src="{{asset('video/hero-video.mp4')}}" type="video/mp4">
                    </video>
                </div>
                <a id="btnPlay">WATCH VIDEO</a>
            </div>
        </div>
    </div>
</section>

<!-- Opaia group -->

<section class="opaia-group">
    <div class="container">
        <a href="{{route('business.fert')}}">
            <div class="opaia-area">
                <img class="opaia-fundo" src="{{asset('img/bu-fertilizer-DwXzXtsF.webp')}}">
                <div>
                    <h4>Opaia Fertilizer</h4>
                    <img src="{{asset('img/icon/icons8_forward_button_64px.png')}}" width="35">
                </div>
            </div>
        </a>
        <a href="{{route('business.motor')}}">
            <div class="opaia-area">
                <img class="opaia-fundo" src="{{asset('img/bu-automotive-DCp9gRwp.webp')}}">
                <div>
                    <h4>Opaia Motors</h4>
                    <img src="{{asset('img/icon/icons8_forward_button_64px.png')}}" width="35">
                </div>
            </div>
        </a>
        <a href="{{route('business.construction')}}">
            <div class="opaia-area">
                <img class="opaia-fundo" src="{{asset('img/bu-engineering-DCt_9SBi.webp')}}">
                <div>
                    <h4>Opaia Engineering and Construction</h4>
                    <img src="{{asset('img/icon/icons8_forward_button_64px.png')}}" width="35">
                </div>
            </div>
        </a>
        <a href="{{route('business.mining')}}">
            <div class="opaia-area"><img class="opaia-fundo" src="{{asset('img/bu-mining-jOxOCCTr.webp')}}">
                <div>
                    <h4>Opaia Mining</h4>
                    <img src="{{asset('img/icon/icons8_forward_button_64px.png')}}" width="35">
                </div>
            </div>
        </a>
        <a href="{{route('business.finance')}}">
            <div class="opaia-area">
                <img class="opaia-fundo" src="{{asset('img/bu-finance-D5tY532M.webp')}}">
                <div>
                    <h4>Opaia Finance</h4>
                    <img src="{{asset('img/icon/icons8_forward_button_64px.png')}}" width="35">
                </div>
            </div>
        </a>
    </div>
</section>


@endsection