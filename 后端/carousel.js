
document.addEventListener('DOMContentLoaded', function() {
    const texts = document.querySelectorAll('.carousel-text');
    let currentIndex = 0;
    let intervalId;

    function showNextText() {
        texts[currentIndex].classList.remove('active');
        currentIndex = (currentIndex + 1) % texts.length;
        texts[currentIndex].classList.add('active');
    }

    function startCarousel() {
        intervalId = setInterval(showNextText, 3000);
    }

    function stopCarousel() {
        clearInterval(intervalId);
    }

    const container = document.querySelector('.carousel-container');
    container.addEventListener('mouseenter', stopCarousel);
    container.addEventListener('mouseleave', startCarousel);

    startCarousel(); // 初始化轮播
});
