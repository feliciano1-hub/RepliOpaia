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
        <form id="form-app">
            @csrf

            <div class="icon-close" onclick="fecha(1)"><img src="{{asset('img/icon/icons8-close.svg')}}" width="20"></div>
            <div class="form-title">
                <h4>Application</h4>
                <p>A OPAIA esta a recrutar profissionais para refirçar a nossa equipa.</p>
            </div>
            <div class="fields">
                <div class="field">
                    <label for="first-name">First name *</label>
                    <input type="text" name="first-name" id="fname" required>
                </div>

                <div class="field">
                    <label for="last-name">Last name *</label>
                    <input type="text" name="last-name" id="lname" required>
                </div>
            </div>
            <div class="fields">
                <div class="field">
                    <label for="year-birth">Year of birth *</label>
                    <input type="number" name="year-birth" min="1930" max="2008" id="ybirth" required>
                </div>

                <div class="field">
                    <label for="nationality">Nationality *</label>
                    <input type="text" name="nationality" id="nt" required>
                </div>
            </div>

            <div class="fields">
                <div class="field">
                    <label for="residence">Country of residence *</label>
                    <input type="text" name="residence" id="resi" required>
                </div>

                <div class="field field-select">
                    <label for="education">Education *</label>
                    <select name="education" required>
                        <option>Ensino Básico</option>
                        <option>Ensino Secundário</option>
                        <option>Ensino Superior</option>
                        <option>Mestrado</option>
                        <option>Doutoramento</option>
                    </select>
                </div>
            </div>

            <div class="fields">
                <div class="field">
                    <label for="email">Email *</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="field">
                    <label for="mobile-phone">Mobile phone *</label>
                    <input type="text" name="mobile-phone" id="phone" required>
                </div>
            </div>

            <div class="fields">
                <div class="field">
                    <label for="degree">Course/Degree</label>
                    <input type="text" name="degree" required id="degree">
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
                <button type="button" id="btn-add"><span>+</span> Add</button>
                <input type="number" name="jobs" id="jobs">
            </div>

            <div id="container-jobs">
                <div class="sub-form" id="sub-form">
                    <h3>Job 1</h3>
                    <button type="button" id="btn-delete"><img src="{{asset('img/icon/icons8-trash.svg')}}" width="20"></button>

                    <div class="fields">
                        <div class="field">
                            <label for="company-1">Company</label>
                            <input type="text" name="company-1" required id="company-1" class="company">
                        </div>
                    </div>

                    <div class="fields">
                        <div class="field">
                            <label for="start-year-1">Start year</label>
                            <input type="number" name="start-year-1" id="ystart" class="start-y">
                        </div>

                        <div class="field">
                            <label for="end-year-1">End year</label>
                            <input type="number" name="end-year-1" placeholder="Leave blank if current" id="yend" class="end-y">
                        </div>


                    </div>
                    <div class="field">
                        <label for="description-1">Description</label>
                        <textarea name="description-1" id="descri" class="descri">

                        </textarea>
                    </div>
                </div>
            </div>

            <div class="btn-form">
                <div class="checkbox">
                    <div class="license">
                        <input type="checkbox" id="terms" name="terms">
                        <label for="terms">By submitting you agree that OPAIA Group stores your data for internal use for recruitment purposes.</label>
                    </div>
                </div>
                <div class="btns-form">
                    <button type="button" id="btn-cancel" onclick="fecha(1)">Cancel</button>
                    <button type="submit" id="btn-submit">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Enviar candidatura -->
<script>
    let jobbox = document.getElementById('jobbox');
    let work = document.getElementsByClassName('work')[0];
    let containerJobs = document.getElementById('container-jobs');
    const btn_add = document.getElementById('btn-add');
    let jobs = document.getElementById('jobs');
    let company = document.getElementById('company-1');
    let btndelete = document.getElementById('btn-delete');
    let descri = document.getElementById('descri');
    let count = 1;
    jobs.value = count;
    let wk = true;

    jobbox.addEventListener('click', addBox);
    descri.addEventListener('click', function() {
        this.setSelectionRange(0, 0);
    });


    // Function AddCompany
    function addBox() {
        if (wk) {
            work.style.display = "none";
            containerJobs.style.display = "none";
            while (count > 1) {
                containerJobs.children[--count].remove();
            }
            company.disabled = true;
            wk = false;
            count = 0;
            jobs.value = count;
        } else {
            work.style.display = "flex";
            containerJobs.style.display = "block";
            company.disabled = false;
            wk = true;
            count = jobs.value = 1;
            // let db = document.querySelector('.sub-form button');
            // db.style.display = "none";

        }
    }

    btn_add.addEventListener('click', function() {
        if (count < 2) {
            let subPrincipal = document.querySelector('.sub-form');
            let btndel = document.querySelector('.sub-form button');
            btndel.style.display = "block";
            btndel.addEventListener('click', function() {
                subPrincipal.remove();
                updateJobs();
            }, false);
        }

        if (count < 3) {
            let h_3 = document.createElement('h3');
            let btnDelete = document.createElement('button');
            let img = document.createElement('img');

            img.src = "/img/icon/icons8-trash.svg";
            img.width = "20";

            btnDelete.appendChild(img);
            btnDelete.type = "button";


            h_3.textContent = `Job ${++count}`;
            jobs.value = count;

            let divs_1 = document.createElement('div');
            divs_1.classList.add('fields');
            let div_1 = document.createElement('div');
            div_1.classList.add('field');

            let lb_company = document.createElement('label');
            let input_company = document.createElement('input');
            lb_company.htmlFor = `company-${count}`;
            lb_company.textContent = "Company";
            input_company.classList.add('company');
            input_company.name = `company-${count}`;
            input_company.type = "text";

            divs_1.appendChild(div_1);
            div_1.appendChild(lb_company);
            div_1.appendChild(input_company);

            // Start year and End year
            let divs_2 = document.createElement('div');
            divs_2.classList.add('fields');
            let div_2 = document.createElement('div');
            div_2.classList.add('field');
            let div_3 = document.createElement('div');
            div_3.classList.add('field');

            let lb_startyear = document.createElement('label');
            let input_startyear = document.createElement('input');
            lb_startyear.htmlFor = `start-year-${count}`;
            lb_startyear.textContent = "Start year";
            input_startyear.name = `start-year-${count}`;
            input_startyear.classList.add('start-y');
            input_startyear.type = "number";

            let lb_endyear = document.createElement('label');
            let input_endyear = document.createElement('input');
            lb_endyear.htmlFor = `end-year-${count}`;
            lb_endyear.textContent = "End year";
            input_endyear.name = `end-year-${count}`;
            input_endyear.classList.add('end-y');
            input_endyear.type = "number";
            input_endyear.placeholder = "Leave blank if current";

            div_2.appendChild(lb_startyear);
            div_2.appendChild(input_startyear);
            divs_2.appendChild(div_2);

            div_3.appendChild(lb_endyear);
            div_3.appendChild(input_endyear);
            divs_2.appendChild(div_3);

            // Description
            let div_4 = document.createElement('div');
            div_4.classList.add('field');

            let lb_description = document.createElement('label');
            lb_description.htmlFor = `description-${count}`;
            let textarea_description = document.createElement('textarea');
            textarea_description.addEventListener('click', function() {
                this.setSelectionRange(0, 0);
            }, false);
            textarea_description.classList.add('descri');
            textarea_description.name = `description-${count}`;

            div_4.appendChild(lb_description);
            div_4.appendChild(textarea_description)

            let sub_form = document.createElement('div');
            sub_form.classList.add('sub-form');


            sub_form.appendChild(h_3);
            sub_form.appendChild(btnDelete);
            sub_form.appendChild(divs_1);
            sub_form.appendChild(divs_2);
            sub_form.appendChild(div_4);

            btnDelete.addEventListener('click', function() {
                sub_form.remove();
                updateJobs();
            }, false);

            containerJobs.appendChild(sub_form);
        } else {
            alert('Só pode adicionar 3 experiencia de trabalho');
        }

    }, false);

    // Actualiza o Subformulario
    function updateJobs() {
        let h_3 = document.querySelectorAll('.sub-form h3');
        let company = document.querySelectorAll('.sub-form .company');
        let start_y = document.querySelectorAll('.sub-form .start-y');
        let end_y = document.querySelectorAll('.sub-form .end-y');
        let descri = document.querySelectorAll('.sub-form .descri');

        count = h_3.length;
        jobs.value = count;


        for (let i = 0; i < h_3.length; i++) {
            h_3[i].textContent = `Job ${i+1}`;
            company[i].name = `company-${i+1}`;
            start_y[i].name = `start-year-${i+1}`;
            end_y[i].name = `end-year-${i+1}`;
            descri[i].name = `description-${i+1}`;
        }

        if (h_3.length == 1) {
            let btndesabled = document.querySelector('.sub-form button');
            btndesabled.style.display = "none";
            console.log(count);
        }
    }

    // Remove subformulario
    // function removeJobs(pos){
    //     containerJobs.children[1].remove();
    //     count--;

    //     if(count==1) btndelete.style.display = "none";  
    //     updateJobs();
    // }


    const email = document.getElementById('email');
    const mobile = document.getElementById('phone');
    let terms = document.getElementById('terms');

    const form_app = document.getElementById('form-app');
    form_app.addEventListener('submit', async function(event) {
        event.preventDefault();


        let y = checkEmail(email);
        let x = checkmobile(mobile);
        let z = checkTerms(terms);

        let dados = Object.fromEntries(new FormData(form_app));


        if (y && x && z) {
            const resposta = fetch("http://localhost:8000/candidatura", {
                    method: "POST",

                    headers: {
                        "Content-type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(dados)
                })
                .then(data => {
                    if (data.status == 200) {
                        emptyFields();
                        fecha(1);
                    } else {
                        console.log('Resposta: ', data.status);
                    }

                }).catch(err => console.log("Errs:", err));
        }

    }, false);
</script>

@endsection