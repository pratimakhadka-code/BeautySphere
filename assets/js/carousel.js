(function () {
    'use strict';

    var track = document.getElementById('bestseller-carousel');
    if (!track) return;

    var offset = 0;
    var speed = 0.4;
    var paused = false;

    track.addEventListener('mouseenter', function () {
        paused = true;
    });

    track.addEventListener('mouseleave', function () {
        paused = false;
    });

    function step() {
        if (!paused) {
            offset += speed;
            var half = track.scrollWidth / 2;
            if (offset >= half) {
                offset = 0;
            }
            track.style.transform = 'translateX(-' + offset + 'px)';
        }
        requestAnimationFrame(step);
    }

    requestAnimationFrame(step);
})();
