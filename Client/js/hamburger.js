const hamburger = document.querySelector('.hamburger');
const menuGroup = document.querySelector('.menu-group');

if (hamburger && menuGroup) { // Added a check to prevent errors
    hamburger.addEventListener('click', () => {
        menuGroup.classList.toggle('active');
        hamburger.classList.toggle('active');
    });
}