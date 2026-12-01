@extends('layouts.navbar');
@section('section')
<section class="fertilizer fundo-gradient">
    <div class="container">
        <div class="fertilizer-header">
            <div class="back" id="back">
                <img src="{{asset('img/icon/icons8_left_100px.png')}}" width="15" alt="" id="icon-back"><a href="{{route('business')}}">BUSINESS UNITS</a>
            </div>
            <div class="busine-unit">
                <div class="head-unit">
                    <div class="line"></div>
                    <h4>BUSINESS UNIT 01</h4>
                </div>
                <h1>OPAIA Fertilizer</h1>
            </div>

            <p>Fueling Africa's agricultural transformation with high-performance nutrition.</p>
        </div>
    </div>
</section>

<section class="fert-overView container">
    <div class="over-view over-sticky">
        <div class="line"></div>
        <h1>Overview</h1>
    </div>

    <div class="over-content">
        <p>Food security is the foundation of every strong economy. Opaia Fertilizer partners with farmers, from smallholders to large agribusinesses, to unlock the productive potential of African soil.</p>
        <div class="over-box">
            <div class="outli">
                <h2>+35%</h2>
                <span>AVERAGE YIELD UPLIFT</span>
            </div>

            <div class="outli">
                <h2>18</h2>
                <span>PROVINCES</span>
            </div>

            <div class="outli">
                <h2>24/7</h2>
                <span>FIELD SUPPORT</span>
            </div>
        </div>
    </div>
</section>

<section class="fert-content container">
    <p class="text-title">Supporting food security, today and for the future</p>
    <div class="our-values">
        <h3>About OPAIA Fertiliser</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>OPAIA Fertiliser represents the Group’s commitment to strengthening Africa’s agricultural value chain and advancing national food security through large-scale industrial investment.</p>
            <p>At its centre is Amufert Group, Opaia Group’s dedicated fertiliser subsidiary, which is developing a world-class ammonia/urea plant and NPK blending platform in Soyo, in the Province of Zaire.</p>
            <p>With a nameplate capacity of 4,000 metric tonnes per day of granulated urea, producing approximately 1.4 million metric tonnes per annum, this project is one of the largest industrial transformation initiatives in Angola’s history. The facility will also produce over 100,000 metric tonnes per annum of NPK fertiliser, leveraging Angola’s natural gas resources and strategic coastal location to create a world-class production platform.</p>
            <p>The strategic significance of this project extends beyond Angola. By establishing large-scale local fertiliser production, Amufert will reduce the region’s dependency on imported fertilisers, improve supply reliability, lower costs for farmers, and make fertilisers accessible in local currency, removing a critical barrier to agricultural productivity across Southern and Central Africa.</p>
            <p>A locally-produced, regionally-distributed supply chain is not simply more cost-efficient, it is more reliable, more responsive, and more strategically resilient for farmers who depend on it.</p>
            <p>Amufert’s operations align closely with Angola’s national development priorities, combining industrialisation, job creation, skills transfer, and the progressive establishment of Angola as a competitive fertiliser producer for the broader African market.</p>
        </div>
    </div>

    <div class="our-values">
        <h3>Market Presence</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>OPAIA Fertiliser, through its Amufert subsidiary, will serve Angola’s domestic agricultural sector and broader regional markets across Southern and Central Africa. The Amufert complex is strategically located in Soyo to support efficient distribution across the region, enabling OPAIA Fertiliser to participate in and help create regional agricultural value chains.</p>
            <p>By establishing large-scale local production capacity, OPAIA Fertiliser supports the reduction of Africa’s reliance on imported fertilisers, improving supply stability, reducing exposure to foreign currency constraints, and enhancing product accessibility for farmers and agribusinesses at competitive prices in local currency.</p>
            <p>This positioning strengthens cross-border trade opportunities, contributes to improved agricultural productivity, and reinforces food security across Africa.</p>
        </div>
    </div>

    <div class="our-values">
        <h3>Financing</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>The development of the Amufert project is supported by a robust and carefully structured financing strategy, reflecting the scale, national importance, and long-term economic impact of the project.</p>
            <p>A key milestone was the financing confirmation by Afreximbank, which announced its participation in the Amufert fertiliser project in Soyo. Afreximbank’s involvement represents strong institutional validation of the project’s fundamentals, its alignment with Africa’s industrialisation agenda, and its potential to strengthen regional food security.</p>
            <p>The participation of leading African and international financial institutions reinforces Opaia Group’s ability to deliver complex, capital-intensive industrial projects that generate lasting economic value for Angola and the wider region.</p>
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
                    <h2>NPK & specialty blends</h2>
                    <p>Formulations calibrated to local crops and soil profiles.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Agricultural and Industrial Transformation</h2>
                    <p>Direct sourcing, port operations and inland distribution.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Agronomic advisory</h2>
                    <p>Field teams supporting growers with data-driven guidance.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Sustainable practices</h2>
                    <p>Efficient nutrition to reduce runoff and environmental impact.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="next-button container">
    <a href="{{route('business.motor')}}">
        <div class="next-button-content outli">
            <div class="next-b-text">
                <span>NEXT UNIT</span>
                <h1>OPAIA Motors</h1>
            </div>
            <div class="next-icon">
                <img src="{{asset('img/icon/icons8_right_100px.png')}}" width="50">
            </div>
        </div>
    </a>
</section>


@endsection