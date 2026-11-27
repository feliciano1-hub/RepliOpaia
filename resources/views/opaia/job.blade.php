@extends('layouts.navbar')

@section('section')

<section class="job">
    <div class="container">
        <div class="section-1 gradient-radial">
            <h1>JOB OPPORTUNITIES</h1>
            <div class="line"></div>
            <p>Build your career alongside teams shaping the future of industry in Africa.</p>
        </div>
        <div class="job-oportunits">
            <p>At Opaia Group, we believe that sustainable growth is driven by people, their expertise, ambition, and commitment to excellence.</p><br><br>
            <p>As a diversified industrial group operating across multiple strategic sectors, Opaia Group offers a dynamic environment where professionals contribute directly to projects that shape industries, strengthen infrastructure, and support long-term economic development.</p><br><br>
            <p>We are continuously seeking talented, motivated individuals who are driven by performance, integrity, and innovation.</p>

            <div class="job-content our-values">
                <h3>Opportunities</h3>
                <div class="line"></div>
                <div class="about-company">
                    <p>Opaia Group offers career opportunities across a wide range of disciplines, including:</p>
                    <ul>
                        <li>· Engineering & Technical Roles</li>
                        <li>· Project Management</li>
                        <li>· Operations & Production</li>
                        <li>· Finance & Administration</li>
                        <li>· Supply Chain & Logistics</li>
                        <li>· Commercial & Business Development</li>
                        <li>· Skilled Trades & Vocational Roles</li>
                    </ul>
                    <p>As our Business Units expand, new opportunities continue to emerge across multiple sectors.</p>
                </div>
            </div>

            <div class="job-content our-values">
                <h3>Equal Opportunity Commitment</h3>
                <div class="line"></div>
                <div class="about-company">
                    <p>Opaia Group is committed to fostering a professional, inclusive, and merit-based work environment. We value diversity, talent, and equal opportunity across all levels of the organisation.</p>
                </div>
            </div>


            <div class="job-content our-values">
                <h3>Professional Development</h3>
                <div class="line"></div>
                <div class="about-company">
                    <p>We are committed to the long-term growth of our workforce.</p>

                    <ul>
                        <a>Opaia Group supports:</a>
                        <li>· Technical and vocational training</li>
                        <li>· Skills development programmes</li>
                        <li>· Leadership and management development</li>
                        <li>· Knowledge transfer and capacity building</li>
                    </ul>
                    <p>Our approach prioritises both professional advancement and personal growth.</p>
                </div>
            </div>

            <div class="job-content our-values">
                <h3>Join Our Team</h3>
                <div class="line"></div>
                <div class="about-company">
                    <p> We welcome applications from qualified professionals and emerging talent who are aligned with Opaia Group’s values and growth ambitions.</p>
                    <p>To apply, please fill in the form below:</p>
                </div>
            </div>

            <div class="job-content our-values">
                <h3>Open Positions</h3>
                <div class="line"></div>
                <div class="box-position outli">
                    <h4>A OPAIA esta a recrutar profissionais para reforçar a nossa equipa.</h4>
                    <div class="box-links"><a href="#" onclick="modals()">ON-SITE</a><a href="#" onclick="modals()">REMOTE</a><a href="#" onclick="modals()">HYBRID</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal">
    <div class="job-modal">
        <div class="icon-close" onclick="fecha()"><img src="{{asset('img/icon/icons8-close.svg')}}" width="20"></div>
        <div class="box-position">
            <h4>A OPAIA esta a recrutar profissionais para reforçar a nossa equipa.</h4>
            <div class="box-links"><a href="#" >ON-SITE</a><a href="#" >REMOTE</a><a href="#" >HYBRID</a></div>
        </div>
        <div class="vagas">
            <ul>
                <p>Vagas disponiveis:</p>
                <li>Assistente Administrativo (a) 1-vaga</li>
                <li>Motorista Profissional 2- Vagas</li>
                <li>Comerciante 3- Vaga</li>
            </ul>
        </div>

        <div class="requisitos-m">
            <ul>
                <p>Requisitos para Motorista:</p>
                <li>- Carta de conduçao categoria C</li>
                <li>- 2 anos de experiência</li>
                <li>- Sem antecedentes criminais</li>
            </ul>
        </div>

        <div class="requisitos-ad">
            <ul>
                <p>Requisitos para Assistente Administrativo (a)</p>
                <li>- Licenciatura em Administraçao</li>
                <li>- Experiencia de trabalho durante 2 anos</li>
                <li>- Boa apresentaçao e comunicaçao</li>
            </ul>
        </div>

        <div class="requisitos-co">
            <ul>
                <p>Requisitos para comerciante</p>
                <li>- Ensino Medio Concluido</li>
                <li>- Experiencias em vendas</li>
                <li>- Boa comunicaçao</li>
            </ul>
        </div>

        <div class="btn-app">
            <a href="">Apply</a>
        </div>
    </div>
</div>

@endsection