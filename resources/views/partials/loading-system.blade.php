{{--
  Global Loading System
  Includes:
  - Top progress bar (plays on every page navigation via anchor clicks)
  - Shimmer CSS keyframes used by skeleton-card component
  - Page-entry animation: content fades in after DOM ready
--}}

<style>
/* ─── Shimmer keyframe ──────────────────────────────── */
@keyframes sk-shimmer {
    0%   { background-position: -600px 0; }
    100% { background-position: 600px 0; }
}
.sk-shimmer {
    background: linear-gradient(
        90deg,
        rgba(255,255,255,0.04) 25%,
        rgba(255,255,255,0.09) 37%,
        rgba(255,255,255,0.04) 63%
    );
    background-size: 600px 100%;
    animation: sk-shimmer 1.4s ease-in-out infinite;
}

/* ─── Top progress bar ──────────────────────────────── */
#uplift-progress-bar {
    position: fixed;
    top: 0; left: 0;
    height: 3px;
    width: 0%;
    z-index: 9999;
    background: linear-gradient(90deg, #6366f1, #14b8a6, #6366f1);
    background-size: 200% 100%;
    animation: bar-gradient 1.2s linear infinite;
    transition: width 0.25s ease, opacity 0.4s ease;
    border-radius: 0 3px 3px 0;
    box-shadow: 0 0 12px rgba(99,102,241,0.6);
    opacity: 0;
    pointer-events: none;
}
#uplift-progress-bar.active {
    opacity: 1;
}
@keyframes bar-gradient {
    0%   { background-position: 0% 0; }
    100% { background-position: 200% 0; }
}

/* ─── AI processing pulse dots ─────────────────────── */
@keyframes ai-dot-bounce {
    0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
    40%           { transform: translateY(-5px); opacity: 1; }
}
.ai-dot { animation: ai-dot-bounce 1.2s ease-in-out infinite; }
.ai-dot:nth-child(2) { animation-delay: 0.15s; }
.ai-dot:nth-child(3) { animation-delay: 0.30s; }

/* ─── Fade-in-up for page content ──────────────────── */
@keyframes page-fade-in {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}
.page-content-ready {
    animation: page-fade-in 0.35s ease-out both;
}
</style>

{{-- Progress bar element --}}
<div id="uplift-progress-bar"></div>

<script>
(function () {
    const bar = document.getElementById('uplift-progress-bar');
    let timer, width = 0;

    function startBar() {
        width = 0;
        bar.style.width = '0%';
        bar.classList.add('active');
        clearInterval(timer);
        timer = setInterval(function () {
            width = width < 80 ? width + (80 - width) * 0.08 : width;
            bar.style.width = width + '%';
        }, 60);
    }

    function finishBar() {
        clearInterval(timer);
        bar.style.width = '100%';
        setTimeout(function () {
            bar.classList.remove('active');
            bar.style.width = '0%';
        }, 400);
    }

    // Trigger on all anchor clicks that navigate away
    document.addEventListener('click', function (e) {
        const a = e.target.closest('a[href]');
        if (!a) return;
        const href = a.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript') || href.startsWith('mailto') || a.target === '_blank') return;
        // Only same-origin navigations
        try {
            const url = new URL(href, location.href);
            if (url.origin !== location.origin) return;
        } catch { return; }
        startBar();
    });

    // Finish bar when page is fully loaded
    window.addEventListener('load', finishBar);
    // Also run page-content animation
    document.addEventListener('DOMContentLoaded', function () {
        // Trigger chart skeletons removal (see dashboard JS)
        document.dispatchEvent(new CustomEvent('uplift:ready'));
    });
})();
</script>
