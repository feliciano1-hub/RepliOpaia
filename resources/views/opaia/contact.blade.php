@extends('layouts.navbar')

@section('section')

<section class="container media-news">
    <div class="section-1 gradient-radial">
        <h1>CONTACT</h1>
        <div class="line"></div>
        <p>Talk to our team about partnerships, careers or general enquiries.</p>
    </div>
    <div class="about-company">
        <p>Opaia Group values open communication with partners, clients, investors, and stakeholders.</p>
        <p>For general enquiries, business opportunities, or corporate communications, please use the contact channel below.</p>

        <div class="contact">
            <div class="endereco">
                <div class="enderecos">
                    <div class="icon-endereco"><img src="{{asset('img/icon/icons8_place_marker_128px.png')}}" alt="icon" width="30"></div>
                    <div>
                        <h4>Headquarters</h4>
                        <p>Dubai, United Arab Emirates</p>
                    </div>
                </div>
                <div class="enderecos">
                    <div class="icon-endereco"><img src="{{asset('img/icon/icons8_place_marker_128px.png')}}" alt="icon" width="30"></div>
                    <div>
                        <h4>Origin</h4>
                        <p>Luanda, Angola</p>
                    </div>
                </div>
                <div class="enderecos">
                    <div class="icon-endereco"><img src="{{asset('img/icon/icons8_envelope_48px.png')}}" alt="icon" width="30"></div>
                    <div>
                        <h4>Email</h4>
                        <p>geral@opaia.co.ao</p>
                    </div>
                </div>
                <div class="enderecos">
                    <div class="icon-endereco"><img src="{{asset('img/icon/icons8_phone_64px.png')}}" alt="icon" width="30"></div>
                    <div>
                        <h4>Phone</h4>
                        <p>+244 222 333 444</p>
                    </div>
                </div>
            </div>

            <div class="formulario">
                <form id="form-contact">
                    <h4>Contact Form</h4>
                    <div class="field">
                        <label for="name">Full name</label>
                        <input type="text" name="name" id="username">
                        
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email">
                        
                    </div>

                    <div class="field">
                        <label for="organisation">Organisation(Opcional)</label>
                        <input type="text" name="organisation" id="organization">
                    </div>

                    <div class="field">
                        <label for="subject">Subject</label>
                        <input type="text" name="subject" id="subject">
                        
                    </div>

                    <div class="field">
                        <label for="message">Message</label>
                        <textarea name="message" id="message">

                        </textarea>
                        <small></small>
                    </div>
                    <button type="submit">Submit Message</button>
                </form>
            </div>


        </div>
        <div class="our-office">
            <div class="email-office">
                <p>For press, communications, or interview enquiries:</p>
                <a href="mailto:devfuca@hotmail.com">geral@opaia.co.ao</a>
            </div>

            <div class="endereco-office our-values">
                <h3>Our Office</h3>
                <div class="line"></div>
                <p>Dubai</p>
                <p>Opaia Group Holding Limited DIFC</p>
                <p>Dubai International Financial Centre<br>
                    Dubai<br>
                    United Arab Emirates</p><br><br>
                <p>Phone: (+971) 58 286 5827</p>
            </div>
        </div>
    </div>
</section>

<script>
    const form_contact = document.getElementById('form-contact');

    const username = document.getElementById('username');
    const useremail = document.getElementById('email');
    const subject = document.getElementById('subject');
    const message = document.getElementById('message');
    const org = document.getElementById("organization");

    form_contact.addEventListener('submit', async function(event) {
        event.preventDefault();

        const x = checkRequired([username, useremail, subject, message]);
        const y = checkEmail(useremail);

        if (x && y) {
            let dados = Object.fromEntries(new FormData(form_contact));

            const resposta = fetch("http://localhost:8000/message", {
                    method: "POST",
                    headers: {
                        "Content-type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(dados)
                })
                .then(data => {
                    console.log("Resposta: ", data.status);
                    if(data.status ==200){
                        username.value = "";
                        useremail.value = "";
                        subject.value = "";
                        message.value = "";
                        org.value = "";
                    }

                }).catch(err => console.log("Errs:", err));
        }
    }, false);

    message.addEventListener('click', function(){
        this.setSelectionRange(0,0);
    })
</script>

@endsection