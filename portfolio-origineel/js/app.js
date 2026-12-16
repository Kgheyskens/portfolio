// Theme Toggle Logic
const themeToggleBtn = document.getElementById('theme-toggle');
const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

const updateIcons = () => {
    const isDark = document.documentElement.classList.contains('dark');
    if (themeToggleDarkIcon) themeToggleDarkIcon.classList.toggle('hidden', isDark);
    if (themeToggleLightIcon) themeToggleLightIcon.classList.toggle('hidden', !isDark);
};

if (themeToggleBtn) {
    updateIcons();
    themeToggleBtn.addEventListener('click', function() {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('color-theme', isDark ? 'dark' : 'light');
        updateIcons();
    });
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

    // 5. Direct URL typing detection (elke keer, niet 1x per sessie)
    // How it works:
    //   - Every link click sets 'navClick' before the browser navigates away
    //   - On page load: if user was already on the site ('siteActive') maar er is
    //     geen 'navClick' flag, dan heeft de gebruiker de URL manueel getypt → 707
    //   - First visit ever (no 'siteActive') is always allowed through
    //   - Belangrijk: we triggeren enkel op BESTAANDE subpagina's. Niet-bestaande
    //     routes worden door Apache naar de 404 gerouteerd (CURRENT_PAGE === 'error'),
    //     en die vangen we hierboven al af.
    //   - Reloads (F5 / Ctrl+Shift+R) en back/forward-navigatie mogen NIET triggeren:
    //     performance navigation type filtert die eruit.
    const existingSubPages = ['about', 'projects', 'cv', 'creations'];
    const isSubPage = existingSubPages.includes(window.CURRENT_PAGE);
    const navigatedViaClick = sessionStorage.getItem('navClick');
    const wasAlreadyOnSite = sessionStorage.getItem('siteActive');
    sessionStorage.removeItem('navClick'); // consume the flag

    const navEntry = (performance.getEntriesByType && performance.getEntriesByType('navigation')[0]) || null;
    const navType = navEntry ? navEntry.type : (performance.navigation ? ['navigate','reload','back_forward','prerender'][performance.navigation.type] : 'navigate');
    const isFreshNavigation = navType === 'navigate';

    if (isFreshNavigation && wasAlreadyOnSite && !navigatedViaClick && isSubPage) {
        window.location.href = 'error.php?code=707';
    }

    // Mark that user has visited the site (set after the check above)
    sessionStorage.setItem('siteActive', '1');

    // Mark all internal link clicks so we know the next page load was via click
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a');
        if (link && link.href && new URL(link.href).origin === window.location.origin) {
            sessionStorage.setItem('navClick', '1');
        }
    });

})();

