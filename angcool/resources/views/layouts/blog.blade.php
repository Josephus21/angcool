<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog</title>

    <style>
/* ---------------------------------------------------
   GLOBAL STYLE — CLEAN WIX-STYLE DESIGN
--------------------------------------------------- */
body {
    margin: 0;
    background: #ffffff;
    font-family: "Segoe UI", Arial, sans-serif;
    color: #333;
}

html { scroll-behavior: smooth; }

/* HEADER (Modern + Minimal) */
.top-bar {
    background: white;
    padding: 32px 50px;
    font-size: 34px;
    font-weight: 700;
    color: #222;
    border-bottom: 1px solid #eee;
}

/* MAIN LAYOUT GRID */
.container {
    display: grid;
    grid-template-columns: auto 300px;
    padding: 40px 60px;
    gap: 40px;
    margin-left: 260px;
}

/* ---------------------------------------------------
   LEFT SIDEBAR — WIX-STYLE MINIMAL PANEL
--------------------------------------------------- */
.sidebar {
    position: fixed;
    top: 140px;
    left: 40px;
    width: 180px;
}

.profile-circle {
    width: 120px;
    height: 120px;
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 18px;
}

.profile-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sidebar-name {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #222;
}

.sidebar a {
    display: block;
    font-size: 16px;
    margin: 14px 0;
    text-decoration: none;
    color: #666;
    padding: 4px 0;
    transition: 0.25s;
    border-left: 3px solid transparent;
}

.sidebar a:hover {
    color: #000;
}

.sidebar a.active {
    color: #111;
    font-weight: 600;
    border-left: 3px solid #ff6a6a;
}

/* ---------------------------------------------------
   SLIDESHOW CARD (Wix-style)
--------------------------------------------------- */
.slideshow-card {
    background: white;
    padding: 0;
    border-radius: 12px;
    height: 420px;
    box-shadow: 0 6px 22px rgba(0,0,0,0.08);
    overflow: hidden;
}

.slideshow-container {
    position: relative;
    width: 100%;
    height: 100%;
}

/* SLIDES */
.slide {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* DOTS */
.dots {
    position: absolute;
    bottom: 18px;
    width: 100%;
    display: flex;
    justify-content: center;
    gap: 8px;
}

.dot {
    width: 10px;
    height: 10px;
    background: #ccc;
    border-radius: 50%;
    transition: 0.3s;
}

.dot.active {
    background: #333;
}

/* ---------------------------------------------------
   ANIMATION CLASSES FOR RANDOM SLIDESHOW
--------------------------------------------------- */

/* Fade */
.fade-animation {
    animation: fadeAnim 1.2s ease forwards;
}
@keyframes fadeAnim {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Zoom In */
.zoom-in {
    animation: zoomIn 1.2s ease forwards;
}
@keyframes zoomIn {
    from { transform: scale(1.2); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/* Zoom Out */
.zoom-out {
    animation: zoomOut 1.2s ease forwards;
}
@keyframes zoomOut {
    from { transform: scale(0.85); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/* Slide Left */
.slide-left {
    animation: slideLeft 1s ease forwards;
}
@keyframes slideLeft {
    from { transform: translateX(40px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

/* Slide Right */
.slide-right {
    animation: slideRight 1s ease forwards;
}
@keyframes slideRight {
    from { transform: translateX(-40px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

/* Slide Up */
.slide-up {
    animation: slideUp 1s ease forwards;
}
@keyframes slideUp {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* Slide Down */
.slide-down {
    animation: slideDown 1s ease forwards;
}
@keyframes slideDown {
    from { transform: translateY(-40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* ---------------------------------------------------
   RIGHT SIDEBAR (Videos)
--------------------------------------------------- */
.right-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 15px;
    color: #111;
}

.right-box {
    background: white;
    border-radius: 12px;
    height: 200px;
    overflow: hidden;
    margin-bottom: 26px;
    box-shadow: 0 6px 22px rgba(0,0,0,0.08);
}

/* ---------------------------------------------------
   ABOUT SECTION — CLEAN GALLERY
--------------------------------------------------- */
section h2 {
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #222;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 25px;
}

.gallery-item {
    border-radius: 12px;
    overflow: hidden;
    height: 240px;
    background: #ddd;
    transition: 0.3s;
    box-shadow: 0 6px 22px rgba(0,0,0,0.08);
}

.gallery-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

    </style>
</head>

<body>

<div class="top-bar">Blog</div>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="profile-circle">
            <img src="/images/Profile.jpg">
        </div>

        <div class="sidebar-name">Angcool John</div>

        <a href="#feed-section" id="link-feed">Feed</a>
        <a href="#about-section" id="link-about">About</a>
        <a href="#contact-section" id="link-contact">Contact</a>
    </div>

    <!-- MAIN CONTENT -->
    <div>

        <!-- FEED SECTION -->
        <section id="feed-section">
            <div class="slideshow-card">
                <div class="slideshow-container">

                    @for ($i = 1; $i <= 8; $i++)
                        <div class="slide">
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
        </section>

        <!-- ABOUT SECTION -->
        <section id="about-section" style="margin-top:80px;">
            <h2>Photography</h2>

            <div class="gallery-grid">
                @for ($i = 1; $i <= 12; $i++)
                    <div class="gallery-item">
                        <img src="/images/gallery/img{{ $i }}.jpg">
                    </div>
                @endfor
            </div>
        </section>

        <!-- CONTACT -->
        <section id="contact-section" style="margin-top:80px;">
            <h2>Contact</h2>
            <p>Soon…</p>
        </section>

    </div>

    <!-- RIGHT SIDEBAR -->
    <div>
        <div class="right-title">Suroy - suroy</div>

        <div class="right-box">
            <video autoplay muted loop style="width:100%; height:100%; object-fit:cover;">
                <source src="/videos/video1.mp4">
            </video>
        </div>

        <div class="right-box">
            <video autoplay muted loop style="width:100%; height:100%; object-fit:cover;">
                <source src="/videos/video2.mp4">
            </video>
        </div>
    </div>

</div>

<!-- ---------------------------------------------------
     JAVASCRIPT — ScrollSpy + Random Transitions Slideshow
--------------------------------------------------- -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    /* -------------------------
       SCROLLSPY
    -------------------------- */
    const sections = {
        "feed-section": document.getElementById("link-feed"),
        "about-section": document.getElementById("link-about"),
        "contact-section": document.getElementById("link-contact"),
    };

    function onScroll() {
        let scrollPos = window.scrollY + 200;
        for (let id in sections) {
            let section = document.getElementById(id);
            let link = sections[id];

            if (scrollPos >= section.offsetTop &&
                scrollPos < section.offsetTop + section.offsetHeight) {
                link.classList.add("active");
            } else {
                link.classList.remove("active");
            }
        }
    }

    window.addEventListener("scroll", onScroll);
    onScroll();

    /* -------------------------
       RANDOM ANIMATED SLIDESHOW
    -------------------------- */
    let slideIndex = 0;
    const slides = document.querySelectorAll(".slide");
    const dots = document.querySelectorAll(".dot");

    const animations = [
        "fade-animation",
        "zoom-in",
        "zoom-out",
        "slide-left",
        "slide-right",
        "slide-up",
        "slide-down"
    ];

    function showSlide(index) {
        slides.forEach(s => { s.style.opacity = 0; s.className = "slide"; });
        dots.forEach(d => d.classList.remove("active"));

        let anim = animations[Math.floor(Math.random() * animations.length)];
        slides[index].classList.add(anim);
        slides[index].style.opacity = 1;
        dots[index].classList.add("active");
    }

    function nextSlide() {
        slideIndex = (slideIndex + 1) % slides.length;
        showSlide(slideIndex);
    }

    showSlide(0);
    setInterval(nextSlide, 3000);

});
</script>

</body>
</html>
