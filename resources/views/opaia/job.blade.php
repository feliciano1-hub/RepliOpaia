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
                        <p>Opaia Group supports:</p>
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
                    <div class="box-links"><a onclick="modals()">ON-SITE</a><a onclick="modals()">REMOTE</a><a onclick="modals()">HYBRID</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal">
    <div class="job-modal">
        <div class="icon-close" onclick="fecha(0)"><img src="{{asset('img/icon/icons8-close.svg')}}" width="20"></div>
        <div class="box-position">
            <h4>A OPAIA esta a recrutar profissionais para reforçar a nossa equipa.</h4>
            <div class="box-links"><a href="#">ON-SITE</a><a href="#">REMOTE</a><a href="#">HYBRID</a></div>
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
            <a onclick="openaply()">Apply</a>
        </div>
    </div>

    <div class="form-modal job-modal">
        <form>
            <div class="icon-close" onclick="fecha(1)"><img src="{{asset('img/icon/icons8-close.svg')}}" width="20"></div>
            <div class="form-title">
                <h4>Application</h4>
                <p>A OPAIA esta a recrutar profissionais para refirçar a nossa equipa.</p>
            </div>
            <div class="fields">
                <div class="field">
                    <label for="first-name">First name *</label>
                    <input type="text" name="first-name">
                </div>

                <div class="field">
                    <label for="last-name">Last name *</label>
                    <input type="text" name="last-name">
                </div>
            </div>
            <div class="fields">
                <div class="field">
                    <label for="year-birth">Year of birth *</label>
                    <input type="number" name="year-birth" min="1930" max="2008">
                </div>

                <div class="field">
                    <label for="nationality">Nationality *</label>
                    <input type="text" name="nationality">
                </div>
            </div>

            <div class="fields">
                <div class="field">
                    <label for="residence">Country of residence *</label>
                    <input type="text" name="residence">
                </div>

                <div class="field field-select">
                    <label for="education">Education *</label>
                    <select>
                        <option>Teste</option>
                    </select>
                </div>
            </div>

            <div class="fields">
                <div class="field">
                    <label for="email">Email *</label>
                    <input type="email" name="email">
                </div>

                <div class="field">
                    <label for="last-name">Mobile phone *</label>
                    <input type="text" name="last-name">
                </div>
            </div>

            <div class="fields">
                <div class="field">
                    <label for="first-name">Course/Degree</label>
                    <input type="text" name="first-name">
                </div>
            </div>
            <div class="checkbox">
                <div class="license">
                    <input type="checkbox" name="licensebox" id="licensebox"><label for="licensebox">Driving license</label>
                </div>
                <div class="license">
                    <input type="checkbox" name="jobbox" id="jobbox"> <label for="jobbox">First job</label>
                </div>
            </div>

            <div class="work">
                <h3>Work experience</h3>
                <button><span>+</span> Add</button>
            </div>

            <div class="sub-form">
                <h3>Job 1</h3>
                <div class="fields">
                    <div class="field">
                        <label for="company">Company</label>
                        <input type="text" name="company">
                    </div>
                </div>

                <div class="fields">
                    <div class="field">
                        <label for="start-year">Start year</label>
                        <input type="number" name="start-year">
                    </div>

                    <div class="field">
                        <label for="end-year">End year</label>
                        <input type="number" name="end-year" placeholder="Leave blank if current">
                    </div>


                </div>
                <div class="field">
                    <label for="description">Description</label>
                    <textarea name="description">

                        </textarea>
                </div>

            </div>

            <div class="btn-form">
                <div class="checkbox">
                    <div class="license">
                        <input type="checkbox" id="terms">
                        <label for="terms">By submitting you agree that OPAIA Group stores your data for internal use for recruitment purposes.</label>
                    </div>
                </div>
                <div class="btns-form">
                    <button id="btn-cancel">Cancel</button>
                    <button id="btn-submit">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection