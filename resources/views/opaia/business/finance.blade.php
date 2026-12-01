@extends('layouts.navbar');
@section('section')
<section class="fundo-gradient finance">
    <div class="container">
        <div class="fertilizer-header">
            <div class="back" id="back">
                <img src="{{asset('img/icon/icons8_left_100px.png')}}" width="15" alt="" id="icon-back"><a href="{{route('business')}}">BUSINESS UNITS</a>
            </div>
            <div class="busine-unit">
                <div class="head-unit">
                    <div class="line"></div>
                    <h4>BUSINESS UNIT 05</h4>
                </div>
                <h1>OPAIA Finance</h1>
            </div>

            <p>Strategic Capital Mobilisation for African Development</p>
        </div>
    </div>
</section>

<section class="fert-overView container">
    <div class="over-view over-sticky">
        <div class="line"></div>
        <h1>Overview</h1>
    </div>

    <div class="over-content">
        <p>OPAIA Finance is one of Opaia Group’s most sophisticated and differentiated platforms, providing structured financing solutions, sovereign-linked capital structures, export credit agency (ECA)-backed financing, and development finance institution (DFI) relationships tailored to African markets. In environments where standard financing channels are limited, OPAIA Finance creates access to long-term capital for industrial and infrastructure projects, supporting not only the Group’s own growth but also its customers, partners, and government counterparties across Africa.</p>
        <div class="over-box">
            <div class="outli">
                <h2>$500M+</h2>
                <span>CAPITAL DEPLOYED</span>
            </div>

            <div class="outli">
                <h2>20+</h2>
                <span>FINANCIAL PARTNERS</span>
            </div>

            <div class="outli">
                <h2>AAA</h2>
                <span>GOVERNANCE STANDARDS</span>
            </div>
        </div>
    </div>
</section>

<section class="fert-content container">
    <p class="text-title">Financing Growth. Enabling Development.</p>
    <div class="our-values">
        <h3>About OPAIA Finance</h3>
        <div class="line"></div>
        <div class="about-company">
            <p> Finance represents the Group’s financial services platform, providing the capital, financial structuring expertise, and institutional partnerships that support Opaia Group’s industrial investments while expanding access to finance across Africa’s productive economy.</p>
            <p>As Opaia Group has grown into one of Angola’s leading diversified industrial groups, the ability to structure sophisticated financing solutions has become a core competitive advantage. OPAIA Finance brings together expertise in project finance, structured finance, trade finance, corporate lending, and financial advisory to support both the Group’s own businesses and those of strategic partners.</p>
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
                    <h2>Structured finance</h2>
                    <p>Bespoke facilities for industrial projects.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Trade & treasury</h2>
                    <p>FX, cash management and hedging solutions.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Corporate adviosry</h2>
                    <p>M&A, valuation and strategic partnerships.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Riks & compliance</h2>
                    <p>Governance aligned with international standards.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="next-button container">
    <a href="{{route('business.fert')}}">
        <div class="next-button-content outli">
            <div class="next-b-text">
                <span>NEXT UNIT</span>
                <h1>OPAIA Fertilizer</h1>
            </div>
            <div class="next-icon">
                <img src="{{asset('img/icon/icons8_right_100px.png')}}" width="50">
            </div>
        </div>
    </a>
</section>


@endsection