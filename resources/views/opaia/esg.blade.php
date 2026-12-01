@extends('layouts.navbar')

@section('section')

<section class="esg">
    <div class="container">
        <div class="section-1 gradient-radial">
            <h1>ESG</h1>
            <div class="line"></div>
            <p>Sustainability is at the core of how we build. Our ESG framework is built on three pillars.</p>
        </div>

        <div class="about-company">
            <p>Responsible Growth. Sustainable Impact.</p>
            <p>At Opaia Group, sustainability is a foundational principle guiding how we invest, operate, and create long-term value.</p>
            <p>As a diversified industrial group, our activities directly influence infrastructure development, industrialisation, and economic progress. We recognise the responsibility that accompanies this role and remain committed to conducting our operations in a manner that is environmentally responsible, socially impactful, and governed by the highest standards of integrity.</p>
        </div>

        <div class="box-esg">
            <div class="box-esg-content">
                <div class="icon-endereco"><img src="{{asset('img/icon/icons8_leaf_48px.png')}}" alt="icon" width="30"></div>
                <div class="box-title">
                    <h3>Environment</h3>
                    <div class="line"></div>
                </div>
                <p>Reducing our footprint through cleaner operations, responsible resource use and sustainable supply chains.</p>
            </div>

            <div class="box-esg-content">
                <div class="icon-endereco"><img src="{{asset('img/icon/icons8-users-96 (1).png')}}" alt="icon" width="30"></div>
                <div class="box-title">
                    <h3>Social</h3>
                    <div class="line"></div>
                </div>
                <p>Investing in people and communities — from safe workplaces to education and local development.</p>
            </div>

            <div class="box-esg-content">
                <div class="icon-endereco"><img src="{{asset('img/icon/icons8_tick_box_52px.png')}}" alt="icon" width="30"></div>
                <div class="box-title">
                    <h3>Governance</h3>
                    <div class="line"></div>
                </div>
                <p>Transparent leadership, strong ethics and accountable decision-making across every business unit.</p>
            </div>
        </div>

        <div class="job-content our-values">
            <h3>Environmental Responsability</h3>
            <div class="line"></div>
            <div class="about-company">
                <p>Opaia Group integrates environmental considerations into the planning, development, and execution of its projects.</p>

                <p>Across our business pillars, we prioritise:</p>
                <ul>
                    <li>· Efficient resource utilisation</li>
                    <li>· Environmental risk management</li>
                    <li>· Compliance with regulatory standards</li>
                    <li>· Adoption of modern, sustainable technologies</li>
                    <li>· Long-term operational sustainability</li>
                </ul>
                <p>We continuously evaluate opportunities to incorporate cleaner technologies, energy efficiency improvements, and environmentally responsible operating frameworks.
                </p>
            </div>
        </div>

        <div class="job-content our-values">
            <h3>Social Impact</h3>
            <div class="line"></div>
            <div class="about-company">
                <p>Opaia Group’s investments are structured to generate broad-based socio-economic benefits.</p>

                <p>Our projects contribute to:</p>
                <ul>
                    <li>· Job creation and workforce development</li>
                    <li>· Local economic participation</li>
                    <li>· Infrastructure access and service expansion</li>
                    <li>· Community development initiatives</li>
                    <li>· Increased agricultural resilience and food security</li>
                </ul>
                <p>Across Angola and our broader markets, we prioritise the development of local talent and capacity. We actively support professional training, technical education, and long-term skills enhancement aligned with the sectors in which we operate.</p>
                <p>Through the OPAIA Foundation, the Opaia Group further supports initiatives promoting entrepreneurship, opportunity creation, and youth empowerment.</p>
            </div>
        </div>

        <div class="job-content our-values">
            <h3>Integrity, Accountability, Transparency</h3>
            <div class="line"></div>
            <div class="about-company">
                <p>Opaia Group recognises that strong corporate governance is fundamental to achieving strategic objectives, managing risk, and creating sustainable long-term value.</p>
                <p>As a diversified industrial group operating across multiple sectors, we maintain governance frameworks designed to ensure disciplined decision-making, operational oversight, and institutional accountability.
                </p>
                <p>Governance Framework</p>
                <p>Opaia Group operates under a governance structure that emphasises clarity of roles, effective oversight, and responsible management.</p>
                <p>Our Board of Directors is an international and interdisciplinary body composed of experienced leaders with deep expertise across industrial, financial, and operational disciplines.
                </p>
                <p>The Board provides strategic direction and oversight, ensuring that Opaia Group’s activities are aligned with long-term objectives, regulatory requirements, and stakeholder interests.
                </p>
            </div>
        </div>

        <div class="job-content our-values">
            <h3>Policies and Compliance documentation</h3>
            <div class="line"></div>
            <div class="about-company">
                <p>Available resources may include:</p>
                <ul>
                    <li>· Environmental and Sustainability Policy</li>
                    <li>· Anti-Bribery and Anti-Corruption Policy</li>
                    <li>· Code of Ethical Conduct</li>
                    <li>· Conflict of Interest Regulation</li>
                    <li>· Internal Regulations</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal">
    <div class="modal-esg">
        <div class="icon-close" onclick="fecha(0)"><img src="{{asset('img/icon/icons8-close.svg')}}" width="20"></div>
        <div>
            <div class="icon-endereco"><img src="{{asset('img/icon/icons8_leaf_48px.png')}}" alt="icon" width="30"></div>
            <h2>Environment</h2>
        </div>
        <p>Reducing our footprint through cleaner operations, responsible resource use and sustainable supply chains.</p>
    </div>
    <div class="modal-esg">
        <div class="icon-close" onclick="fecha(1)"><img src="{{asset('img/icon/icons8-close.svg')}}" width="20"></div>
        <div>
            <div class="icon-endereco"><img src="{{asset('img/icon/icons8-users-96 (1).png')}}" alt="icon" width="30"></div>
            <h2>Social</h2>
        </div>
        <p>Investing in people and communities — from safe workplaces to education and local development.</p>
    </div>
    <div class="modal-esg">
        <div class="icon-close" onclick="fecha(2)"><img src="{{asset('img/icon/icons8-close.svg')}}" width="20"></div>
        <div>
            <div class="icon-endereco"><img src="{{asset('img/icon/icons8_tick_box_52px.png')}}" alt="icon" width="30"></div>
            <h2>Governance</h2>
        </div>
        <p>Transparent leadership, strong ethics and accountable decision-making across every business unit.</p>
    </div>
</div>

<script>
    window.onload = function(){
        const esgBox = document.getElementsByClassName('box-esg-content');
        for(let i = 0; i<esgBox.length; i++){
            esgBox[i].classList.add('active');
        }
    } 
</script>

@endsection