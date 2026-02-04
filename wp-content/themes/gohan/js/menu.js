
const menuButton = document.querySelector('.menu-button');
const closeButton = document.querySelector('.close-button');
const overlay = document.querySelector('.overlay');

menuButton.addEventListener('click', () => {
    overlay.style.display = 'flex';
    menuButton.style.display = 'none';
    closeButton.style.display = 'flex';
});

closeButton.addEventListener('click', () => {
    overlay.style.display = 'none';
    menuButton.style.display = 'flex';
    closeButton.style.display = 'none';
});

// back-to-top button
window.onscroll = function() {
    var backToTopButton = document.getElementById('back-to-top');
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        backToTopButton.style.display = "block";
    } else {
        backToTopButton.style.display = "none";
    }
};

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}
