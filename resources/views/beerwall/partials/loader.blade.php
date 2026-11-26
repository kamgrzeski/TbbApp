<style>
    .bw-loader {
        position: fixed; inset: 0; z-index: 9999;
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2.5vh;
        background: #0B0B0B;
        transition: opacity .4s ease, visibility .4s ease;
    }
    .bw-loader.is-hidden { opacity: 0; visibility: hidden; pointer-events: none; }
    .bw-loader__spinner {
        width: 9vh; height: 9vh; border-radius: 50%;
        border: 0.8vh solid rgba(255,255,255,.12);
        border-top-color: var(--gold, #E6C200);
        animation: bw-loader-spin 0.9s linear infinite;
    }
    .bw-loader__text {
        color: var(--text-muted, #CFCFCF); font-family: sans-serif;
        font-size: 2.6vh; letter-spacing: 0.2em; text-transform: uppercase;
    }
    @keyframes bw-loader-spin { to { transform: rotate(360deg); } }
</style>
<div id="bw-loader" class="bw-loader" role="status" aria-live="polite">
	<div class="bw-loader__spinner"></div>
	<div class="bw-loader__text">Ładowanie piw…</div>
</div>
