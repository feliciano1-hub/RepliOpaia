@extends('layouts.navbar');
@section('section')
<section class="construction fundo-gradient">
    <div class="container">
        <div class="fertilizer-header">
            <div class="back" id="back">
                <img src="{{asset('img/icon/icons8_left_100px.png')}}" width="15" alt="" id="icon-back"><a href="{{route('business')}}">BUSINESS UNITS</a>
            </div>
            <div class="busine-unit">
                <div class="head-unit">
                    <div class="line"></div>
                    <h4>BUSINESS UNIT 03</h4>
                </div>
                <h1>OPAIA Engineering & Construction</h1>
            </div>

            <p>Nation-Building Infrastructure</p>
        </div>
    </div>
</section>

<section class="fert-overView container">
    <div class="over-view over-sticky">
        <div class="line"></div>
        <h1>Overview</h1>
    </div>

    <div class="over-content">
        <p>OPAIA Engineering & Construction represents the Group’s foundational business pillar, delivering large-scale infrastructure and industrial projects across Africa.
            Through this unit, Opaia Group plays a critical role in supporting national development through the delivery of strategic assets in sectors including water, energy, healthcare, and urban infrastructure.</p>
        <div class="over-box">
            <div class="outli">
                <h2>80+</h2>
                <span>PROJECTS DELIVERED</span>
            </div>

            <div class="outli">
                <h2>5M</h2>
                <span>MAN-HOURS WORKED</span>
            </div>

            <div class="outli">
                <h2>ISO</h2>
                <span>CERTIFIED MANAGEMENT</span>
            </div>
        </div>
    </div>
</section>

<section class="fert-content container">
    <p class="text-title">Building infrastructure, enabling national development</p>
    <div class="our-values">
        <h3>About OPAIA Engineering and Construction</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>OPAIA Engineering and Construction represents the Group’s foundational business pillar and a central driver of its long-term value creation strategy.</p>
            <p>Since 2014, OPAIA Engineering and Construction has been actively engaged by multiple Angolan Ministries and Provinces to deliver critical infrastructure projects across the country, mainly focussed on water, energy, healthcare and transportation/mobility infrastructure. The Business Unit has developed extensive capabilities in engineering, procurement, and construction (EPC), supporting initiatives that are fundamental to Africa’s social, economic, and industrial development.</p>
            <p>A significant portion of the Business Unit’s early activities focused on the water sector, where OPAIA Engineering and Construction was contracted by the Ministry of Energy and Water to reinforce and rehabilitate water supply and distribution systems across numerous municipalities. These projects played a vital role in expanding access to potable water, improving public health outcomes, and strengthening essential public infrastructure.</p>
            <p>Among its other notable undertakings, OPAIA Engineering and Construction has contributed to the development and modernisation of major healthcare facilities, supporting Angola’s efforts to enhance medical capacity, service delivery, and long-term healthcare resilience. These projects include large-scale hospital construction, rehabilitation, and equipping programmes executed in collaboration with leading international engineering and construction partners.</p>
            <p>OPAIA Engineering & Construction also generates significant socio-economic impact through local employment, technical skills development, and the strengthening of Angola’s domestic construction and engineering ecosystem.</p>
        </div>
    </div>

    <div class="our-values">
        <h3>Market Presence</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>OPAIA Engineering and Construction operates across multiple sectors of the infrastructure landscape, supporting both public and private developments.</p>
            <ul>
                <p> The Business Unit’s project portfolio spans:</p>
                <li>· National and municipal water systems</li>
                <li>· Healthcare facilities and hospitals</li>
                <li>· Educational infrastructure</li>
                <li>· Civic and urban development</li>
                <li>· Strategic industrial assets</li>
            </ul>
            <p>OPAIA Engineering and Construction has demonstrated the ability to deliver projects ranging from municipal-scale infrastructure to complex, multi-phase national developments.</p>
        </div>
    </div>

    <div class="our-values">
        <h3>Financing</h3>
        <div class="line"></div>
        <div class="about-company">
            <p>OPAIA Engineering and Construction projects are supported by structured and robust financing frameworks aligned with the scale and long-term nature of national infrastructure development.</p>
            <p>The Business Unit benefits from strong relationships with international engineering and construction partners and financial export finance institutions. These partnerships enable the execution of large, capital-intensive projects while maintaining disciplined financial governance and delivery certainty.</p>
            <p>Recent projects have attracted the interest and participation of leading Export Credit Agencies and international financial institutions, reflecting confidence in OPAIA Engineering and Construction’s execution capabilities, project governance standards, and strategic alignment with Africa’s development priorities.</p>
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
                    <h2>EPC delivery</h2>
                    <p>Engineering, procurement and construction end-to-end.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Civil & industrial works</h2>
                    <p>Plants, warehouses, roads and utilities.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Energy infrastructure</h2>
                    <p>Power, water and process installations.</p>
                </div>
            </div>
        </div>
        <div class="sub-grid outli">
            <div>
                <div class="icon-over">
                    <img src="{{asset('img/icon/icons8_checkmark_100px.png')}}" width="20">
                </div>
                <div class="text-over">
                    <h2>Project management</h2>
                    <p>PMO discipline, HSE culture and cost control.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="next-button container">
    <a href="{{route('business.mining')}}">
        <div class="next-button-content outli">
            <div class="next-b-text">
                <span>NEXT UNIT</span>
                <h1>OPAIA Mining</h1>
            </div>
            <div class="next-icon">
                <img src="{{asset('img/icon/icons8_right_100px.png')}}" width="50">
            </div>
        </div>
    </a>
</section>


@endsection