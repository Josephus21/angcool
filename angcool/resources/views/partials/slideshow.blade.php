<style>
/* The card that holds the slideshow */
.slideshow-card {
    background: #b3b3b3;
    padding: 0;
    border-radius: 15px;
    height: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;  /* IMPORTANT: prevents overflow */
}

/* Slideshow frame */
.slideshow-container {
    position: relative;      /* IMPORTANT: keeps slides inside */
    width: 100%;
    height: 100%;
    overflow: hidden;        /* IMPORTANT: clips image edges */
    border-radius: 15px;
}

/* Each slide sits on top of each other */
.slide {
    position: absolute;      /* stacks slides perfectly */
    width: 100%;
    height: 100%;
    opacity: 0;              /* hidden by default */
    transition: opacity 1s ease-in-out;
}

/* Prevent giant images */
.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;       /* PERFECT FIT: fills card correctly */
}

    </style>


<div class="slideshow-card">
    <div class="slideshow-container">

    @for ($i = 1; $i <= 8; $i++)
    <div class="slide fade">
        <img src="/images/slides/slide{{ $i }}.jpg">
    </div>
    @endfor

    <div class="dots">
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>

</div>
</div>

<script>
let slideIndex = 0;
const slides = document.getElementsByClassName("slide");
const dots = document.getElementsByClassName("dot");

slides[0].style.display = "block";
slides[0].style.opacity = 1;
dots[0].classList.add("active");

for (let i = 0; i < slides.length; i++) {
    slides[i].style.position = "absolute";
    slides[i].style.width = "100%";
    slides[i].style.height = "100%";
    slides[i].style.opacity = 0;
    slides[i].style.transition = "opacity 1s ease-in-out";
}

function showSlides() {
    slides[slideIndex].style.opacity = 0;
    slideIndex = (slideIndex + 1) % slides.length;
    slides[slideIndex].style.opacity = 1;

    for (let d of dots) d.classList.remove("active");
    dots[slideIndex % dots.length].classList.add("active");

    setTimeout(showSlides, 3000);
}

setTimeout(showSlides, 3000);
</script>
