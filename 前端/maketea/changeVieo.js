document.addEventListener("DOMContentLoaded", function() {
    var buttons = document.querySelectorAll(".video-button");
    buttons.forEach(function(button) {
        button.addEventListener("click", function(event) {
            var videoSrc = button.getAttribute("data-video-src");
            changeVideo(videoSrc);
        });
    });
});

function changeVideo(videoSrc) {
    var video = document.getElementById('main-video');
    var source = document.getElementById('video-source');
    source.src = videoSrc;
    video.load();
    video.play();
}