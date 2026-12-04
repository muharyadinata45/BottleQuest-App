(function () {
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    var palette = ['#35C8B4', '#A4CF4A', '#EDF7BE', '#C2F2E4', '#0F3D36', '#ffffff'];

    function countUp() {
        if (reduce) return;
        document.querySelectorAll('[data-count]').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-count'), 10) || 0;
            var suffix = el.getAttribute('data-suffix') || '';
            var start = performance.now(), dur = 1000;
            (function frame(now) {
                var p = Math.min(1, (now - start) / dur);
                var v = Math.round(target * (1 - Math.pow(1 - p, 3)));
                el.textContent = v.toLocaleString('id-ID') + suffix;
                if (p < 1) requestAnimationFrame(frame);
            })(start);
        });
    }

    function confetti() {
        if (reduce) return;
        var box = document.createElement('div');
        box.className = 'confetti';
        for (var i = 0; i < 80; i++) {
            var c = document.createElement('i');
            c.style.left = Math.random() * 100 + '%';
            c.style.background = palette[Math.floor(Math.random() * palette.length)];
            c.style.animationDuration = (2.2 + Math.random() * 2.2) + 's';
            c.style.animationDelay = (Math.random() * 0.8) + 's';
            c.style.transform = 'rotate(' + Math.random() * 360 + 'deg)';
            box.appendChild(c);
        }
        document.body.appendChild(box);
        setTimeout(function () { box.remove(); }, 6000);
    }

    function initRankModal() {
        var modal = document.getElementById('rankModal');
        if (!modal) return;
        var type = modal.getAttribute('data-type');
        if (type !== 'down') confetti();
        function close() { modal.remove(); }
        modal.addEventListener('click', function (e) {
            if (e.target === modal || e.target.hasAttribute('data-close')) close();
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    }

    function init() {
        countUp();
        initRankModal();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
