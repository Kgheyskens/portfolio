// Theme: see js/lights.js (lights on = light mode).

// A link to /about#journey: jump straight to that part once everything has loaded.
if (location.hash) {
    let target = null;
    try { target = document.querySelector(location.hash); } catch (e) { /* not a valid selector */ }
    if (target) addEventListener('load', () => setTimeout(() => target.scrollIntoView({ behavior: 'instant', block: 'start' }), 50));
}

// ── Easter Egg Triggers ─────────────────────────────────────────────
(function() {
    // Stop als we al op de error pagina zijn (ook wanneer Apache via ErrorDocument
    // intern naar error.php heeft gerouteerd maar de URL in de adresbalk ongewijzigd blijft)
    if (window.location.pathname.includes('error.php')) return;
    if (window.CURRENT_PAGE === 'error') return;

    const jokeCodes = [700,701,702,703,704,705,706,707,710,711,712,718,719,720,721,722,723,724,725,726,727,740,749,750,771,797];

    function triggerEgg(code) {
        const selectedCode = code || jokeCodes[Math.floor(Math.random() * jokeCodes.length)];
        // Gebruik een relatief pad. Dit werkt altijd als error.php in dezelfde map staat.
        const redirectUrl = 'error.php?code=' + selectedCode;
        
        console.log("Easter Egg getriggerd! Code:", selectedCode);
        window.location.href = redirectUrl;
    }

    // 1. Konami Code (↑ ↑ ↓ ↓ ← → ← → B A)
    // We gebruiken 'key' namen in plaats van keycodes voor betere ondersteuning
    const konamiSequence = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
    let konamiIndex = 0;

    document.addEventListener('keydown', (e) => {
        const key = e.key.toLowerCase() === 'b' || e.key.toLowerCase() === 'a' ? e.key.toLowerCase() : e.key;
        const targetKey = konamiSequence[konamiIndex].toLowerCase() === 'b' || konamiSequence[konamiIndex].toLowerCase() === 'a' ? konamiSequence[konamiIndex].toLowerCase() : konamiSequence[konamiIndex];

        if (key === targetKey) {
            konamiIndex++;
            if (konamiIndex === konamiSequence.length) {
                konamiIndex = 0;
                triggerEgg();
            }
        } else {
            konamiIndex = 0;
        }
    });

    // 3. Autoclicker Detection (100 clicks in 3 seconds = inhuman speed)
    let clickTimestamps = [];
    document.addEventListener('mousedown', () => {
        const now = Date.now();
        clickTimestamps.push(now);
        // Only keep clicks from the last 3 seconds
        clickTimestamps = clickTimestamps.filter(t => now - t < 3000);
        if (clickTimestamps.length >= 100) {
            clickTimestamps = [];
            triggerEgg(701);
        }
    });

    // 5. Console easter egg: make()
    //   Only reachable for people who open the browser console on purpose,
    //   so a normal visitor (or someone following a link) is never redirected.
    //   make('hack') is the way to the 707 "Hacker Detected" page.
    const muted = 'color:' + getComputedStyle(document.documentElement).getPropertyValue('--kg-muted').trim();
    console.log(
        "%cHey, you opened the console.%c\n" +
        "I like making things: code, drawings, 3D prints, and a lot of baking.\n" +
        "Try make('cake'), make('print'), make('drawing') or make('code').",
        'font-weight:600', muted
    );

    const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

    window.make = async function (thing) {
        switch (String(thing || '').toLowerCase()) {
            case 'cake':
            case 'brownies':
                console.log('Preheating the oven...');
                await sleep(600);
                console.log('Mixing...');
                await sleep(600);
                console.log('Done. Sadly the console has no way to share it.');
                return 'cake';
            case 'print':
                for (let layer = 40; layer <= 240; layer += 100) {
                    console.log('Printing layer ' + layer + ' / 240');
                    await sleep(500);
                }
                console.log('Print finished. No spaghetti this time.');
                return 'print';
            case 'drawing':
                console.log(
                    '   /\_/\\n' +
                    '  ( o.o )   Not my best work.\n' +
                    '   > ^ <    The real ones are on /about.'
                );
                return 'drawing';
            case 'code':
                console.log('Writing code...');
                await sleep(600);
                console.log("It works on my machine. If you want to see more than that: make('hack')");
                return 'code';
            case 'hack':
                console.log('Hmm. Let me check something...');
                await sleep(800);
                triggerEgg(707);
                return 'busted';
            default:
                console.log("I can make: 'cake', 'print', 'drawing', 'code'. Or try 'hack', if you dare.");
                return undefined;
        }
    };

})();
