<?php
/**
 * Three small animated scenes for the background story on the home page (inline SVG).
 * They play when the element gets the class "is-active" (see index.php).
 *   0 = electromechanics: a ladder-logic program (Siemens PLC) that switches on
 *   1 = software: a web page that builds itself in a browser
 *   2 = both: the real wiring of the 3D-printed car (LEESMIJ: 3xAAA, switch,
 *       100 Ω / 220 Ω, white and red LEDs) with current flowing to the LEDs
 * Colours come from the theme tokens (css/input.css, .kg-scene).
 */
function story_scene(int $n, string $label): void
{
    $aria = 'role="img" aria-label="' . e($label) . '"';
    if ($n === 0): ?>
        <svg viewBox="0 0 400 300" class="kg-scene-svg" <?= $aria ?>>
            <text x="40" y="34" class="t-muted">OB1 · MAIN</text>
            <!-- power rails -->
            <line x1="40" y1="60" x2="40" y2="250" class="s-base s-thick"/>
            <line x1="360" y1="60" x2="360" y2="250" class="s-base s-thick"/>
            <!-- rung 1: START (NO) · STOP (NC) · MOTOR coil -->
            <text x="120" y="92" text-anchor="middle" class="t-muted">I0.0 START</text>
            <text x="206" y="92" text-anchor="middle" class="t-muted">I0.1 STOP</text>
            <text x="300" y="92" text-anchor="middle" class="t-muted">Q0.0 MOTOR</text>
            <line x1="40" y1="120" x2="110" y2="120" class="s-base"/>
            <line x1="110" y1="104" x2="110" y2="136" class="s-base"/><line x1="130" y1="104" x2="130" y2="136" class="s-base"/>
            <line x1="130" y1="120" x2="196" y2="120" class="s-base"/>
            <line x1="196" y1="104" x2="196" y2="136" class="s-base"/><line x1="216" y1="104" x2="216" y2="136" class="s-base"/>
            <line x1="194" y1="134" x2="218" y2="106" class="s-base"/>
            <line x1="216" y1="120" x2="282" y2="120" class="s-base"/>
            <circle cx="300" cy="120" r="18" class="s-base coil"/>
            <line x1="318" y1="120" x2="360" y2="120" class="s-base"/>
            <!-- rung 2: MOTOR (NO) · RUN lamp -->
            <text x="120" y="182" text-anchor="middle" class="t-muted">Q0.0</text>
            <text x="300" y="182" text-anchor="middle" class="t-muted">H1 RUN</text>
            <line x1="40" y1="210" x2="110" y2="210" class="s-base"/>
            <line x1="110" y1="194" x2="110" y2="226" class="s-base"/><line x1="130" y1="194" x2="130" y2="226" class="s-base"/>
            <line x1="130" y1="210" x2="282" y2="210" class="s-base"/>
            <circle cx="300" cy="210" r="18" class="s-base lamp"/>
            <line x1="287" y1="197" x2="313" y2="223" class="s-base"/><line x1="313" y1="197" x2="287" y2="223" class="s-base"/>
            <line x1="318" y1="210" x2="360" y2="210" class="s-base"/>
            <!-- live: the contacts close and power flows -->
            <line x1="110" y1="120" x2="130" y2="120" class="s-live close" style="--d:.2s"/>
            <line x1="40" y1="120" x2="110" y2="120" class="s-live flow" pathLength="1" style="--d:.3s"/>
            <line x1="130" y1="120" x2="196" y2="120" class="s-live flow" pathLength="1" style="--d:.55s"/>
            <line x1="196" y1="120" x2="216" y2="120" class="s-live close" style="--d:.75s"/>
            <line x1="216" y1="120" x2="282" y2="120" class="s-live flow" pathLength="1" style="--d:.8s"/>
            <line x1="110" y1="210" x2="130" y2="210" class="s-live close" style="--d:1.25s"/>
            <line x1="40" y1="210" x2="110" y2="210" class="s-live flow" pathLength="1" style="--d:1.3s"/>
            <line x1="130" y1="210" x2="282" y2="210" class="s-live flow" pathLength="1" style="--d:1.5s"/>
            <circle cx="300" cy="120" r="18" class="on-ok" style="--d:1.05s"/>
            <circle cx="300" cy="210" r="18" class="on-ok" style="--d:1.75s"/>
            <text x="40" y="276" class="t-ok" style="--d:1.9s">● RUN</text>
        </svg>
    <?php elseif ($n === 1): ?>
        <svg viewBox="0 0 400 300" class="kg-scene-svg" <?= $aria ?>>
            <rect x="20" y="24" width="360" height="252" rx="12" class="f-page s-base"/>
            <line x1="20" y1="54" x2="380" y2="54" class="s-base"/>
            <circle cx="40" cy="39" r="4" class="f-muted"/><circle cx="54" cy="39" r="4" class="f-muted"/><circle cx="68" cy="39" r="4" class="f-muted"/>
            <rect x="120" y="31" width="160" height="16" rx="8" class="f-raised"/>
            <text x="200" y="43" text-anchor="middle" class="t-muted">kgworks.be</text>
            <!-- the page builds itself, block by block -->
            <rect x="40" y="70" width="70" height="10" rx="3" class="blk f-ink" style="--d:.1s"/>
            <rect x="270" y="70" width="30" height="10" rx="3" class="blk f-muted" style="--d:.2s"/>
            <rect x="310" y="70" width="50" height="10" rx="3" class="blk f-muted" style="--d:.25s"/>
            <rect x="40" y="102" width="190" height="20" rx="4" class="blk f-ink" style="--d:.45s"/>
            <rect x="40" y="132" width="230" height="8" rx="3" class="blk f-muted" style="--d:.6s"/>
            <rect x="40" y="146" width="180" height="8" rx="3" class="blk f-muted" style="--d:.65s"/>
            <rect x="40" y="166" width="76" height="22" rx="5" class="blk f-action" style="--d:.85s"/>
            <rect x="40" y="206" width="100" height="52" rx="6" class="blk f-raised" style="--d:1.05s"/>
            <rect x="150" y="206" width="100" height="52" rx="6" class="blk f-raised" style="--d:1.15s"/>
            <rect x="260" y="206" width="100" height="52" rx="6" class="blk f-raised" style="--d:1.25s"/>
            <text x="370" y="148" text-anchor="end" class="t-muted blk" style="--d:1.45s">&lt;x-card /&gt;</text>
        </svg>
    <?php else: ?>
        <svg viewBox="0 0 400 300" class="kg-scene-svg" <?= $aria ?>>
            <text x="40" y="34" class="t-muted">PORSCHE 911 · 1:20 · LED</text>
            <!-- battery 3xAAA -->
            <line x1="40" y1="120" x2="40" y2="170" class="s-base s-thick"/>
            <line x1="52" y1="132" x2="52" y2="158" class="s-base"/>
            <text x="62" y="150" class="t-muted">3×AAA</text>
            <!-- wiring: BAT+ → switch → 100 Ω → white LED; switch → 220 Ω → red LED; return to BAT- -->
            <path d="M40 120 V80 H110" class="s-base"/>
            <line x1="110" y1="80" x2="140" y2="66" class="s-base"/>
            <text x="108" y="58" class="t-muted">SW1</text>
            <path d="M144 80 H180" class="s-base"/>
            <rect x="180" y="72" width="40" height="16" rx="2" class="s-base f-page"/><text x="182" y="108" class="t-muted">100 Ω</text>
            <path d="M220 80 H262" class="s-base"/>
            <path d="M262 68 L262 92 L284 80 Z" class="s-base led-w"/><line x1="286" y1="68" x2="286" y2="92" class="s-base"/>
            <path d="M286 80 H340 V250 H52 V170" class="s-base"/>
            <path d="M160 80 V150 H180" class="s-base"/>
            <rect x="180" y="142" width="40" height="16" rx="2" class="s-base f-page"/><text x="182" y="178" class="t-muted">220 Ω</text>
            <path d="M220 150 H262" class="s-base"/>
            <path d="M262 138 L262 162 L284 150 Z" class="s-base led-r"/><line x1="286" y1="138" x2="286" y2="162" class="s-base"/>
            <path d="M286 150 H340" class="s-base"/>
            <!-- switch closes, current flows, LEDs light up -->
            <line x1="110" y1="80" x2="144" y2="80" class="s-live close" style="--d:.2s"/>
            <path d="M40 120 V80 H110 M144 80 H180 M220 80 H262 M286 80 H340 V250 H52 V170" class="current" style="--d:.4s"/>
            <path d="M160 80 V150 H180 M220 150 H262 M286 150 H340" class="current" style="--d:.4s"/>
            <circle cx="273" cy="80" r="16" class="glow-w" style="--d:1s"/>
            <circle cx="273" cy="150" r="16" class="glow-r" style="--d:1.1s"/>
            <text x="300" y="72" class="t-muted">LED</text>
            <text x="300" y="142" class="t-muted">LED</text>
        </svg>
    <?php endif;
}
