document.addEventListener("DOMContentLoaded", function() {

    const slides = document.querySelectorAll(".slide");
    const prevBtn = document.querySelector(".left");
    const nextBtn = document.querySelector(".right");
    let currentIndex = 0;
    const total = slides.length;
    let isAnimating = false;


    slides.forEach((slide, i) => {
        slide.style.left = (i === 0 ? "0%" : "100%");
    });


    function goNext() {
        if (isAnimating) return;
        isAnimating = true;

        let nextIndex = (currentIndex + 1) % total;

        slides[nextIndex].style.left = "100%";
        slides[currentIndex].style.left = "0%";


        requestAnimationFrame(() => {
            slides[currentIndex].style.transition = "left 0.6s ease";
            slides[nextIndex].style.transition = "left 0.6s ease";

            slides[currentIndex].style.left = "-100%";
            slides[nextIndex].style.left = "0%";

            setTimeout(() => {
                slides[currentIndex].style.transition = "none";
                slides[nextIndex].style.transition = "none";

                currentIndex = nextIndex;
                isAnimating = false;
            }, 600);
        });
    }


    function goPrev() {
        if (isAnimating) return;
        isAnimating = true;

        let prevIndex = (currentIndex - 1 + total) % total;

        slides[prevIndex].style.left = "-100%";
        slides[currentIndex].style.left = "0%";

        requestAnimationFrame(() => {
            slides[currentIndex].style.transition = "left 0.6s ease";
            slides[prevIndex].style.transition = "left 0.6s ease";

            slides[currentIndex].style.left = "100%";
            slides[prevIndex].style.left = "0%";

            setTimeout(() => {
                slides[currentIndex].style.transition = "none";
                slides[prevIndex].style.transition = "none";

                currentIndex = prevIndex;
                isAnimating = false;
            }, 600);
        });
    }

    nextBtn.addEventListener("click", goNext);
    prevBtn.addEventListener("click", goPrev);


    setInterval(goNext, 5000);

});

const backToTopBtn = document.getElementById("backToTop");

window.addEventListener("scroll", () => {
    if (window.scrollY > 300) {
        backToTopBtn.style.opacity = "1";
        backToTopBtn.style.visibility = "visible";
        backToTopBtn.style.transform = "translateY(0)";
    } else {
        backToTopBtn.style.opacity = "0";
        backToTopBtn.style.visibility = "hidden";
        backToTopBtn.style.transform = "translateY(20px)";
    }
});

backToTopBtn.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});


