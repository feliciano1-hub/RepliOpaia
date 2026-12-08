// Nav Bar

let op = document.getElementsByClassName('op-link');
let line_1 = document.getElementsByClassName('line-1');


for (let y = 0; y < op.length; y++) {
    op[y].firstChild.addEventListener('mouseover', function () {
        let test = op[y].className.includes('active');

        if (!test) {
            line_1[y].style.width = "100%";
            line_1[y].style.transition = "width ease-in 0.2s";
        }

    });
}

for (let y = 0; y < op.length; y++) {
    op[y].firstChild.addEventListener('mouseout', function () {
        let test = op[y].className.includes('active');

        if (!test) {
            line_1[y].style.width = "0%";
            line_1[y].style.transition = "width ease-out 0.2s";
        }

    });
}


let index = 0;
let index_anterior = 0;

const slides = document.getElementById('slides');
const slide = document.getElementsByClassName('slide');
let slide_img = document.getElementsByClassName('points');


// Slide
function mostraSlide() {

    for (let i = 0; i < 4; i++) {
        if (i != index)
            slide[i].style.visibility = "hidden";
        slide[i].style.backgroundColor = "#e5611400";
    }

    setTimeout(function () {
        slide[index].style.visibility = "visible";
        slide[index].style.backgroundColor = "#e56014ff";
        slide[index].style.transition = "background-color ease-in 0.3s";
        slide_img[index_anterior].classList.remove('point-orange');
        slide_img[index_anterior].classList.add('point');
        slide_img[index].classList.remove('point');
        slide_img[index].classList.add('point-orange');

        index_anterior = index;
    }, 50);
}

function avancar() {
    index++;

    if (index > 3) {
        index = 0;
    }
    mostraSlide();
}

function voltar() {
    index--;

    if (index < 0) {
        index = 3;
    }
    mostraSlide();
}

// Btn-Lang

let btn_lang = document.getElementById('btn-select');
let langs = document.getElementsByClassName('langs')[0];
let lang_selected = document.getElementById('lang-selected');
let lang_op = document.getElementsByClassName('lang-op');
let ctr = true;
let icon_globe = document.getElementById('icon-globe');

btn_lang.addEventListener('click', function () {
    if (ctr) {
        langs.style.display = "flex";
        ctr = false;
    } else {
        langs.style.display = "none";
        ctr = true;
    }
}, false);


btn_lang.addEventListener('mouseover', function () {
    icon_globe.src = "/img/icon/icons8_globe_100px_1.png";
}, false);

btn_lang.addEventListener('mouseout', function () {
    icon_globe.src = "/img/icon/icons8_globe_100px.png";
}, false);

for (let i = 0; i < lang_op.length; i++) {
    lang_op[i].addEventListener('click', function () {
        lang_selected.innerHTML = lang_op[i].textContent;
    }, false);
}


const btnPlay = document.getElementById('btnPlay');
const videoPlay = document.getElementById('play-video');

if (btnPlay != null) {
    btnPlay.addEventListener('click', function () {
        videoPlay.play();
    }, false);

    videoPlay.addEventListener('click', function () {
        videoPlay.play();
    }, false);
}

// Fertilizer

let icon_back = document.getElementById('icon-back');
let back = document.getElementById('back');

if (icon_back != null) {

    back.addEventListener('mouseover', function () {
        icon_back.src = "/img/icon/icons8_left_100px_1.png";
    }, false);

    back.addEventListener('mouseout', function () {
        icon_back.src = "/img/icon/icons8_left_100px.png";
    }, false);

}

// Modal

let modal = document.querySelector('.modal');
let icon_close = document.getElementsByClassName('icon-close');
let body = document.querySelector('body');
let job_modal = document.querySelector('.job-modal');
let form_modal = document.querySelector('.form-modal');


// Modal ESG
let modal_esg = document.getElementsByClassName('modal-esg');
let box_esg_content = document.getElementsByClassName('box-esg-content');


for (let i = 0; i < box_esg_content.length; i++) {
    box_esg_content[i].addEventListener('click', function () {
        modals();
        modal_esg[i].style.display = "flex";

    }, false);
}


function fecha(p) {
    icon_close[p].classList.add('active');
    setTimeout(function () {
        modal.style.visibility = 'hidden';
        body.classList.remove('open-modal');

        if (job_modal != null) {
            job_modal.style.display = "none";
            form_modal.style.display = "none";
        }else{
            modal_esg[p].style.display = "none";
        }

    }, 200);
}

// function fechar(p) {
//     fecha(p);
    
// }

function modals() {
    for (let i = 0; i < icon_close.length; i++) {
        icon_close[i].classList.remove('active');
    }
    modal.style.visibility = "visible";
    body.classList.add('open-modal');

    if (job_modal != null) job_modal.style.display = "flex";


    // icon_close[0].classList.remove('active');
    // icon_close[1].classList.remove('active');
}

function openaply() {
    job_modal.style.display = "none";
    form_modal.style.display = "flex";
}


