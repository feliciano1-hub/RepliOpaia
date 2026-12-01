@extends('layouts.navbar');
@section('section')
<section class="mining fundo-gradient">
    <div class="container">
        <div class="fertilizer-header">
            <div class="back" id="back">
                <img src="{{asset('img/icon/icons8_left_100px.png')}}" width="15" alt="" id="icon-back"><a href="{{route('business')}}">BUSINESS UNITS</a>
            </div>
            <div class="busine-unit">
                <div class="head-unit">
                    <div class="line"></div>
                    <h4>BUSINESS UNIT 04</h4>
                </div>
                <h1>OPAIA Mining</h1>
            </div>

            <p>Mineral Extraction for Fertiliser Production</p>
        </div>
    </div>
</section>

<section class="fert-overView container">
    <div class="over-view over-sticky">
        <div class="line"></div>
        <h1>Overview</h1>
    </div>

    <div class="over-content">
        <p>Africa's mineral wealth only creates lasting prosperity when it is extracted responsibly and processed close to home. Opaia Mining operates with geological rigor, modern equipment and a genuine social contract.</p>
        <div class="over-box">
            <div class="outli">
                <h2>3</h2>
                <span>ACTIVE CONCESSIONS</span>
            </div>

            <div class="outli">
                <h2>100%</h2>
                <span>ENVIRONMENTAL COMPLIANCE</span>
            </div>

            <div class="outli">
                <h2>1200+</h2>
                <span>DIRECT & INDIRECT JOBS</span>
            </div>
        </div>
    </div>
</section>

<section class="fert-content container">
    <p class="text-title">Phosphate Mining: The Foundation of Africa’s Fertiliser Self-Sufficiency</p>
    <div class="our-values">
        <div class="about-company">
            <p>OPAIA Mining represents Opaia Group’s strategic participation in Africa’s natural resource sector, with a primary and deliberate focus developing phosphate supply, the critical raw material at the heart of Africa’s ambition to produce NPK fertilisers locally and reduce its dependency on imported agricultural inputs.</p>
            <p>The strategic rationale behind OPAIA Mining is clear: to support Africa’s long-term industrial and agricultural self-sufficiency through the vertical integration of fertiliser raw materials.</p>
            <p>OPAIA Mining is a foundational pillar of the Group’s broader industrialisation strategy, directly connected to the Amufert fertiliser project and to the goal of creating an Angola-based, vertically integrated fertiliser value chain.</p>
            <p>By developing local phosphate resources, OPAIA Mining plans to reduce Africa’s reliance on imported raw materials, improve supply chain resilience, lower exposure to foreign currency constraints, and enable local farmers to access locally manufactured fertilisers at competitive prices and in local currency. These are strategic imperatives for Africa’s food security and long-term agricultural productivity.</p>
            <p>The timing dimension is also critically important. In agriculture, the difference between fertiliser delivered on time and fertiliser delivered late can mean the difference between a productive harvest and a failed one. Developing local and regional supply chains for fertiliser raw materials therefore has strategic importance not only from an industrial perspective, but from a food security and agricultural resilience perspective.</p>
            <p>OPAIA Mining’s activities are guided by disciplined operational standards, regulatory compliance, and a long-term approach to responsible resource management.</p>
        </div>
    </div>



    <div class="our-values">
        <h3>Financing</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>OPAIA Mining benefits from Opaia Group’s disciplined investment philosophy, robust financial governance, and strong institutional relationships. These frameworks enable the Business Unit to pursue projects requiring significant technical expertise, risk management discipline, and lifecycle-focused capital planning.</p>
            <p>By integrating operational capability with sophisticated financial structuring, OPAIA Mining supports sustainable project development while maintaining alignment with Africa’s economic and industrial priorities.</p>
        </div>
    </div>
</section>

<section class="capacity container">
    <div class="over-view">
        <div class="line"></div>
        <h1>Capabilities</h1>
    </div>
    <div class="grid-box">
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Exploration</h2>
                    <p>Geological surveying and resource evaluation.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Mine operations</h2>
                    <p>Efficient extraction with modern equipment.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Processing & logistics</h2>
                    <p>Beneficiation and integrated export logistics.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>ESG & community</h2>
                    <p>Enviromental care and social investment.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="next-button container">
    <a href="{{route('business.finance')}}">
        <div class="next-button-content outli">
            <div class="next-b-text">
                <span>NEXT UNIT</span>
                <h1>OPAIA Finance</h1>
            </div>
            <div class="next-icon">
                <img src="{{asset('img/icon/icons8_right_100px.png')}}" width="50">
            </div>
        </div>
    </a>
</section>


@endsection