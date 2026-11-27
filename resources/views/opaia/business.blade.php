@extends('layouts.navbar')
@section('section')
<section class="business-units ">
    <div class="container">
        <div class="section-1 gradient-radial">
            <h1>BUSINESS UNITS</h1>
            <div class="line"></div>
            <p>Five business units delivering across strategic sectors essential to Africa's industrial transformation.</p>
        </div>

        <div class="grid-box">

            <div class="grid-boxs">
                <a href="{{route('business.fert')}}">
                    <div class="grid-img"><img src="{{asset('img/bu-fertilizer-DwXzXtsF.webp')}}"></div>
                    <div class="grid-content">
                        <h4>OPAIA Fertilizer</h4>
                        <p>Agricultural and Industrial Transformation</p>
                        <a href="#">Learn more</a>
                    </div>
                </a>
            </div>


            <div class="grid-boxs">
                <a href="{{route('business.motor')}}">
                    <div class="grid-img"><img src="{{asset('img/bu-automotive-DCp9gRwp.webp')}}"></div>
                    <div class="grid-content">
                        <h4>OPAIA Motors</h4>
                        <p>Mobility and Automotive Solutions</p>
                        <a href="#">Learn more</a>
                    </div>
                </a>
            </div>
            <div class="grid-boxs">
                <a href="{{route('business.construction')}}">
                    <div class="grid-img"><img src="{{asset('img/bu-engineering-DCt_9SBi.webp')}}"></div>
                    <div class="grid-content">
                        <h4>OPAIA Engineering & Construction</h4>
                        <p>Nation-Building Infrastructure</p>
                        <a href="#">Learn more</a>
                    </div>
                </a>
            </div>
            <div class="grid-boxs">
                <a href="{{route('business.mining')}}">
                    <div class="grid-img"><img src="{{asset('img/bu-mining-jOxOCCTr.webp')}}"></div>
                    <div class="grid-content">
                        <h4>OPAIA Mining</h4>
                        <p>Mineral Extraction for Fertiliser Production</p>
                        <a href="#">Learn more</a>
                    </div>
                </a>
            </div>
            <div class="grid-boxs">
                <a href="{{route('business.finance')}}">
                    <div class="grid-img"><img src="{{asset('img/bu-finance-D5tY532M.webp')}}"></div>
                    <div class="grid-content">
                        <h4>OPAIA Finance</h4>
                        <p>Strategic Capital Mobilisation for African Development</p>
                        <a href="#">Learn more</a>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection