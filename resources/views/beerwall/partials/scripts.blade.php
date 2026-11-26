<!-- Firebase SDK -->
<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getDatabase, ref, onValue } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-database.js";

    // Konfiguracja Firebase
    const firebaseConfig = {
        apiKey: "AIzaSyD9VCl6GVfQ-x6ACq7h0d_7jYyH-8reDzk",
        authDomain: "tbbspzoo-e8c83.firebaseapp.com",
        databaseURL: "https://tbbspzoo-e8c83-default-rtdb.firebaseio.com",
        projectId: "tbbspzoo-e8c83",
        storageBucket: "tbbspzoo-e8c83.firebasestorage.app",
        messagingSenderId: "828358200785",
        appId: "1:828358200785:web:0eadc8f11e37c3572924f0",
        measurementId: "G-B1L955ERC3"
    };

    const app = initializeApp(firebaseConfig);
    const db = getDatabase(app);
    const beerRef = ref(db, 'beers');

    // Opcjonalny limit liczby pozycji (widok 6 kranów); brak = wszystkie piwa
    const tapLimit = {{ isset($tapLimit) ? (int) $tapLimit : 'null' }};

    // Loader zasłania widok do czasu pierwszej odpowiedzi z Firebase (settings + beers),
    // żeby przekąski nie pojawiały się przed listą piw
    const loaderEl = document.getElementById('bw-loader');
    const pendingLoads = new Set(['settings', 'beers']);
    const finishLoad = (key) => {
        pendingLoads.delete(key);
        if (pendingLoads.size === 0) hideLoader();
    };
    const hideLoader = () => loaderEl?.classList.add('is-hidden');

    let closingSettings = null;

    const applyClosing = () => {
        if (!closingSettings) return;

        const daysMap = { 0: 'sunday', 1: 'monday', 2: 'tuesday', 3: 'wednesday', 4: 'thursday', 5: 'friday', 6: 'saturday' };
        const now = new Date();
        const closeTimeStr = closingSettings[daysMap[now.getDay()] + '_close_time'];
        if (!closeTimeStr) return;

        const currentTimeStr = now.toTimeString().substring(0, 5);
        document.getElementById('closed-overlay').style.display =
            currentTimeStr >= closeTimeStr.substring(0, 5) ? 'flex' : 'none';
    };

    onValue(ref(db, 'settings'), (snapshot) => {
        closingSettings = snapshot.val();
        applyClosing();
        finishLoad('settings');
    }, () => hideLoader()); // błąd odczytu: nie blokuj widoku na zawsze

    setInterval(applyClosing, 30000);

    onValue(beerRef, (snapshot) => {
        const data = snapshot.val();
        const listContainer = document.getElementById('list');
        listContainer.innerHTML = '';

        const beersArray = !data ? [] : (Array.isArray(data) ? data : Object.values(data));
        // Przy tapLimit zawsze tyle pozycji; brakujące piwa to puste, wyszarzone miejsca
        const slots = tapLimit
            ? Array.from({ length: tapLimit }, (_, i) => beersArray[i] ?? null)
            : beersArray;

        slots.forEach((beer, index) => {
                const row = document.createElement('article');
                if (!beer) {
                    row.className = 'row is-empty';
                    row.innerHTML = `<div class="mug"><div class="beer-badge">${index + 1}</div></div>`;
                    listContainer.appendChild(row);
                    return;
                }
                row.className = `row ${beer.is_ended ? 'is-end' : ''} ${beer.is_coming_soon ? 'is-coming' : ''}`;

                // Logika odznak (badges)
                let badgeHtml = '';
                if (beer.is_coming_soon) {
                    badgeHtml = '<div class="coming-soon-badge">WKRÓTCE DOSTĘPNE</div>';
                } else if (beer.is_premiere) {
                    badgeHtml = '<div class="premiere-badge">PREMIERA</div>';
                } else if (beer.is_limited) {
                    badgeHtml = '<div class="limited-badge">LIMITOWANA EDYCJA</div>';
                }

                const endOverlay = beer.is_ended ? '<div class="end-overlay">WYPRZEDANE</div>' : '';

                row.innerHTML = `
                ${badgeHtml}
                ${endOverlay}
                
                <div class="mug">
                    <div class="beer-badge">${index + 1}</div>
                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M14 16h28v34a6 6 0 0 1-6 6H20a6 6 0 0 1-6-6V16z"/>
                        <path d="M42 22h6a6 6 0 0 1 6 6v10a6 6 0 0 1-6 6h-6"/>
                    </svg>
                </div>
                
                <div class="info">
                    <div class="name">
                        ${beer.beer_name}
                        <span class="style-line">/ ${beer.beer_style}</span>
                    </div>
                    <div class="beer-desc">${beer.beer_description || ''}</div>
                </div>
                
                <div class="stats">
                    <div class="stat">
                        <div class="val">${beer.beer_blg}°</div>
                        <div class="lbl">Blg</div>
                    </div>
                    <div class="stat">
                        <div class="val">${beer.beer_alc}%</div>
                        <div class="lbl">Alk.</div>
                    </div>
                </div>
                
                <div class="prices">
                    <div class="price">
                        <span class="vol">0.25L</span>
                        <span class="amt">${beer.beer_price_small} <span style="font-size: 20px">zł</span></span>
                    </div>
                    <div class="price">
                        <span class="vol">0.5L</span>
                        <span class="amt">${beer.beer_price_medium} <span style="font-size: 20px">zł</span></span>
                    </div>
                    <div class="price">
                        <span class="vol">1L</span>
                        <span class="amt">${beer.beer_price_large} <span style="font-size: 20px">zł</span></span>
                    </div>
                </div>
            `;
                listContainer.appendChild(row);
        });
        finishLoad('beers');
    }, () => hideLoader()); // błąd odczytu: nie blokuj widoku na zawsze
</script>

<script>
    function tick() {
        const timeEl = document.getElementById('time');
        const dateEl = document.getElementById('date');
        if (!timeEl || !dateEl) return; // widok bez zegara
        const d = new Date();
        timeEl.textContent = d.toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' });
        const months = ["stycznia","lutego","marca","kwietnia","maja","czerwca","lipca","sierpnia","września","października","listopada","grudnia"];
        const days = ["Niedz.","Pon.","Wt.","Śr.","Czw.","Pt.","Sob."];
        document.getElementById('date').textContent = `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
    }
    tick();
    setInterval(tick, 2000);
</script>