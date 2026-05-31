// Horizontal scroll using mouse wheel for services
const slider = document.querySelector('.service-slider');

slider.addEventListener('wheel', (e) => {
    e.preventDefault();
    slider.scrollLeft += e.deltaY;
});
document.querySelectorAll('.service-card button').forEach(btn => {
    btn.addEventListener('click', () => {
        alert("Service details page coming soon!");
    });
});
let currentIndex = 0;

function moveSlide(index) {
    const track = document.querySelector('.carousel-track');
    const dots = document.querySelectorAll('.dot');

    currentIndex = index;
    track.style.transform = `translateX(-${index * 100}%)`;

    dots.forEach(dot => dot.classList.remove('active'));
    dots[index].classList.add('active');
}