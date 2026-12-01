@extends('layouts.navbar');
@section('section')
<section class="fundo-gradient motors">
    <div class="container">
        <div class="fertilizer-header">
            <div class="back" id="back">
                <img src="{{asset('img/icon/icons8_left_100px.png')}}" width="15" alt="" id="icon-back"><a href="{{route('business')}}">BUSINESS UNITS</a>
            </div>
            <div class="busine-unit">
                <div class="head-unit">
                    <div class="line"></div>
                    <h4>BUSINESS UNIT 02</h4>
                </div>
                <h1>OPAIA Motors</h1>
            </div>

            <p>Mobility, distribution and aftersales for a fast-growing market.</p>
        </div>
    </div>
</section>

<section class="fert-overView container">
    <div class="over-view over-sticky">
        <div class="line"></div>
        <h1>Overview</h1>
    </div>

    <div class="over-content">
        <p>Mobility is what turns geography into opportunity. Opaia Automotive brings the world's most trusted brands to Angola and keeps them moving , with certified workshops, genuine parts and fleet solutions built for African conditions.</p>
        <div class="over-box">
            <div class="outli">
                <h2>12+</h2>
                <span>GLOBAL BRANDS REPRESENTED</span>
            </div>

            <div class="outli">
                <h2>9</h2>
                <span>SERVICE CENTERS</span>
            </div>

            <div class="outli">
                <h2>48h</h2>
                <span>PARTS DELIVERY SLA</span>
            </div>
        </div>
    </div>
</section>

<section class="fert-content container">
    <p class="text-title">Made in Africa, For the World</p>
    <div class="our-values">
        <h3>About OPAIA Motors</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>OPAIA Motors represents the Group’s strategic investment in Angola’s automotive and mobility sector, supporting national industrialisation, job creation, and transport accessibility.</p>
            <p>Launched in January 2026, OPAIA Motors operates Angola’s only vehicle assembly facility - a state-of-the-art industrial facility located in the Zona Económica Especial (ZEE) in Luanda. The plant has an installed production capacity of 22,000 light vehicles and 1,000 buses per year, marking a transformational milestone for Angola’s manufacturing landscape.</p>
            <p>As one of Angola’s most significant domestic vehicle assembly platforms and a producer of quality, affordable commercial and private vehicles, OPAIA Motors directly addresses Africa’s growing mobility needs while reducing reliance on imported vehicles. The Business Unit is designed to deliver durable, cost-efficient transport solutions tailored to Africa’s operating environment and infrastructure realities.</p>
            <p>The facility currently employs over 1,500 Angolans, with expansion plans targeting 3,500 direct jobs, reinforcing Opaia Group’s long-term commitment to workforce development and national capacity building.</p>
            <p>Recognised by the Government of Angola as a national priority project, Opaia Motors represents a significant step in establishing Angola’s automotive manufacturing industry and strengthening long-term industrial competitiveness.</p>
        </div>
    </div>

    <div class="our-values">
        <h3>Market Presence</h3>
        <div class="line"></div>
        <div class="about-company">

            
            <ul>
                <p>OPAIA Motors serves Angola’s commercial, public sector, and private mobility markets. The Business Unit’s product portfolio is designed to support:</p>
                <li>· Commercial transport and logistics</li>
                <li>· Public transportation networks</li>
                <li>· Corporate fleet solutions</li>
                <li>· Private vehicle ownership</li>
            </ul>
        </div>
    </div>

    <div class="our-values">
        <h3>Financing</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>The development of OPAIA Motors reflects Opaia Group’s disciplined capital deployment strategy and long-term industrial investment philosophy.</p>
            <p>The Business Unit benefits from structured financing frameworks and strong institutional partnerships aligned with the scale and strategic importance of Angola’s automotive manufacturing sector. These financial arrangements support plant development, technology integration, production scaling, and future product expansion initiatives.</p>
            <p>OPAIA Motors benefits from a robust ecosystem of international partners spanning manufacturing, industrial technology, and financial institutions.</p>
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
                    <h2>Official dealerships</h2>
                    <p>Passenger, commercial and heavy vehicles.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Certified aftersales</h2>
                    <p>Workshops with OEM training and genuine parts.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Fleet solutions</h2>
                    <p>Long-term supply, service and financing for corporates.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>New mobility</h2>
                    <p>Electrification and connected mobility pilots.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="next-button container">
    <a href="{{route('business.construction')}}">
        <div class="next-button-content outli">
            <div class="next-b-text">
                <span>NEXT UNIT</span>
                <h1>OPAIA Engineering & Construction</h1>
            </div>
            <div class="next-icon">
                <img src="{{asset('img/icon/icons8_right_100px.png')}}" width="50">
            </div>
        </div>
    </a>
</section>


@endsection