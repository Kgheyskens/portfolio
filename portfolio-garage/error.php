<?php
$currentPage = 'error';
require 'includes/init.php';

// Force English on error pages to preserve the jokes
$translations = json_decode(file_get_contents(__DIR__ . '/lang/en.json'), true) ?: [];
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$errorCode = $_GET['code'] ?? '404';

$errorData = [
    // 1XX - 5XX (Standard)
    '100' => ['title' => 'Continue', 'msg' => 'Server received headers. Keep sending the body.'],
    '101' => ['title' => 'Switching Protocols', 'msg' => 'Switching to a different protocol as requested.'],
    '102' => ['title' => 'Processing', 'msg' => 'Still working on it. Preventing a timeout.'],
    '103' => ['title' => 'Early Hints', 'msg' => 'Preloading resources while preparing the full response.'],
    '200' => ['title' => 'OK', 'msg' => 'Request succeeded. This is the code you want to see.'],
    '201' => ['title' => 'Created', 'msg' => 'New resource created successfully.'],
    '202' => ['title' => 'Accepted', 'msg' => 'Request accepted for asynchronous processing.'],
    '203' => ['title' => 'Non-Authoritative Information', 'msg' => 'Request worked, but a proxy modified the response.'],
    '204' => ['title' => 'No Content', 'msg' => 'Processed successfully, but nothing to return.'],
    '205' => ['title' => 'Reset Content', 'msg' => 'Request succeeded. Please reset your view.'],
    '206' => ['title' => 'Partial Content', 'msg' => 'Delivering part of the resource.'],
    '207' => ['title' => 'Multi-Status', 'msg' => 'Response contains multiple status codes.'],
    '208' => ['title' => 'Already Reported', 'msg' => 'Internal members already listed elsewhere.'],
    '218' => ['title' => 'This is Fine', 'msg' => 'Everything is on fire, but the server insists everything is fine.'],
    '226' => ['title' => 'IM Used', 'msg' => 'Server fulfilled request using instance manipulations.'],
    '300' => ['title' => 'Multiple Choices', 'msg' => 'Multiple options exist. Please pick one.'],
    '301' => ['title' => 'Moved Permanently', 'msg' => 'Resource moved to a new URL forever.'],
    '302' => ['title' => 'Found', 'msg' => 'Resource temporarily lives at a different URI.'],
    '303' => ['title' => 'See Other', 'msg' => 'Redirecting to a different resource using GET.'],
    '304' => ['title' => 'Not Modified', 'msg' => 'Resource hasn\'t changed. Use your cache.'],
    '307' => ['title' => 'Temporary Redirect', 'msg' => 'Maintaining HTTP method during redirect.'],
    '308' => ['title' => 'Permanent Redirect', 'msg' => 'Permanently moved. Maintaining HTTP method.'],
    '400' => ['title' => 'Bad Request', 'msg' => 'Server can\'t process request due to client error.'],
    '401' => ['title' => 'Unauthorized', 'msg' => 'Missing or invalid authentication.'],
    '402' => ['title' => 'Payment Required', 'msg' => 'Reserved for digital payment systems.'],
    '403' => ['title' => 'Forbidden', 'msg' => 'Permissions denied. Re-authentication won\'t help.'],
    '404' => ['title' => 'This is not the page you\'re looking for', 'msg' => 'I have a bad feeling about this...'],
    '405' => ['title' => 'Method Not Allowed', 'msg' => 'Resource doesn\'t support this request method.'],
    '406' => ['title' => 'Not Acceptable', 'msg' => 'No content matching your Accept headers.'],
    '407' => ['title' => 'Proxy Authentication Required', 'msg' => 'Authenticate with the proxy server first.'],
    '408' => ['title' => 'Request Timeout', 'msg' => 'Server timed out waiting for the request.'],
    '409' => ['title' => 'Conflict', 'msg' => 'Conflict with the current state of the resource.'],
    '410' => ['title' => 'Gone', 'msg' => 'Resource permanently disappeared.'],
    '411' => ['title' => 'Length Required', 'msg' => 'Request needs a Content-Length header.'],
    '412' => ['title' => 'Precondition Failed', 'msg' => 'Conditional request failed validation.'],
    '413' => ['title' => 'Payload Too Large', 'msg' => 'Request is too big to process.'],
    '414' => ['title' => 'URI Too Long', 'msg' => 'The requested URL is longer than server limits.'],
    '415' => ['title' => 'Unsupported Media Type', 'msg' => 'Unsupported media format.'],
    '416' => ['title' => 'Range Not Satisfiable', 'msg' => 'Requested range doesn\'t exist.'],
    '417' => ['title' => 'Expectation Failed', 'msg' => 'Server can\'t meet Expect header requirements.'],
    '418' => ['title' => "I'm a Teapot", 'msg' => 'The server refuses to brew coffee because it is a teapot.'],
    '421' => ['title' => 'Misdirected Request', 'msg' => 'Request sent to the wrong server.'],
    '422' => ['title' => 'Unprocessable Entity', 'msg' => 'Semantic errors in your request.'],
    '423' => ['title' => 'Locked', 'msg' => 'The resource is currently locked.'],
    '424' => ['title' => 'Failed Dependency', 'msg' => 'Request failed due to a previous failure.'],
    '425' => ['title' => 'Too Early', 'msg' => 'Request might be replayed later. Blocked for security.'],
    '426' => ['title' => 'Upgrade Required', 'msg' => 'Please switch to a required protocol.'],
    '428' => ['title' => 'Precondition Required', 'msg' => 'Conditional request required for versioning.'],
    '429' => ['title' => 'Too Many Requests', 'msg' => 'Rate limited. Slow down.'],
    '431' => ['title' => 'Request Header Fields Too Large', 'msg' => 'Headers are too big to process.'],
    '451' => ['title' => 'Unavailable for Legal Reasons', 'msg' => 'Resource removed for legal compliance.'],
    '500' => ['title' => 'Internal Server Error', 'msg' => 'Generic error. Something broke on the hosting side.'],
    '501' => ['title' => 'Not Implemented', 'msg' => 'Server doesn\'t support this functionality.'],
    '502' => ['title' => 'Bad Gateway', 'msg' => 'Invalid response from upstream server.'],
    '503' => ['title' => 'Service Unavailable', 'msg' => 'Temporary overload or maintenance.'],
    '504' => ['title' => 'Gateway Timeout', 'msg' => 'Network issue or upstream server overload.'],
    '505' => ['title' => 'HTTP Version Not Supported', 'msg' => 'Requested HTTP version not supported.'],
    '506' => ['title' => 'Variant Also Negotiates', 'msg' => 'Infinite loop in server configuration.'],
    '507' => ['title' => 'Insufficient Storage', 'msg' => 'Disk full. Can\'t complete request.'],
    '508' => ['title' => 'Loop Detected', 'msg' => 'Operation stopped due to an infinite loop.'],
    '510' => ['title' => 'Not Extended', 'msg' => 'Further extensions required.'],
    '511' => ['title' => 'Network Authentication Required', 'msg' => 'Authenticate to gain network access.'],

    // 7xx Unofficial "Funny" Codes
    '700' => ['title' => 'Meh', 'msg' => "The server doesn't really feel like doing anything right now."],
    '701' => ['title' => '¯\_(ツ)_/¯', 'msg' => "Don't click so fast."],
    '702' => ['title' => 'Emojis Required', 'msg' => 'The server refuses to process requests without emojis.'],
    '703' => ['title' => 'Bored', 'msg' => 'The server has been running too long and is bored.'],
    '704' => ['title' => 'Conditions Not Met', 'msg' => "The server will only respond if you say 'please'."],
    '705' => ['title' => 'Existential Crisis', 'msg' => 'The server is questioning its purpose in life.'],
    '706' => ['title' => 'Delete Your Account', 'msg' => 'The server suggests you reconsider your life choices.'],
    '707' => ['title' => 'Hacker Detected', 'msg' => 'Nice try! The server knows what you did.'],
    '710' => ['title' => 'PHP', 'msg' => 'This error was caused by PHP being PHP.'],
    '711' => ['title' => 'Conditions Not Met', 'msg' => 'The server needs a coffee break.'],
    '712' => ['title' => 'NoSQL', 'msg' => "No SQL? No data. It's that simple."],
    '718' => ['title' => 'Intern Broke It', 'msg' => 'Someone gave the intern root access again.'],
    '719' => ['title' => 'Used Alarm', 'msg' => 'The server went to sleep and forgot to set an alarm.'],
    '720' => ['title' => 'Impossible', 'msg' => "That's impossible! The server doesn't know how to handle this."],
    '721' => ['title' => 'Known Unknown', 'msg' => 'The server knows something went wrong, but not what.'],
    '722' => ['title' => 'Unknown Unknown', 'msg' => "The server doesn't even know what went wrong."],
    '723' => ['title' => 'Tricky', 'msg' => 'The server is confused by your trickery.'],
    '724' => ['title' => 'This Line Should Be Unreachable', 'msg' => 'Congratulations! You reached the unreachable.'],
    '725' => ['title' => 'It Works on My Machine', 'msg' => "The developer swears this works perfectly on their laptop."],
    '726' => ['title' => "It's a Feature, Not a Bug", 'msg' => 'What you consider a bug, we consider a feature.'],
    '727' => ['title' => '32 Bits Is Plenty', 'msg' => 'The server ran out of bits.'],
    '740' => ['title' => 'Computer Says No', 'msg' => 'Computer says no.'],
    '749' => ['title' => 'The Alarm Is Alarming', 'msg' => 'Too many alarms. The server is overwhelmed.'],
    '750' => ['title' => 'Didn\'t Bother', 'msg' => "The server got your request but couldn't be bothered."],
    '771' => ['title' => 'Cacti', 'msg' => 'The server has been replaced by a cactus.'],
    '777' => ['title' => 'Jackpot', 'msg' => 'Spin to win! Can you hit the jackpot?'],
    '788' => ['title' => 'Kaboom', 'msg' => "Let's go out with a boom"],
    '797' => ['title' => 'Annoying Easter Egg', 'msg' => 'You found an easter egg! Unfortunately it does nothing useful.'],
];

if (!isset($errorData[$errorCode])) $errorCode = '404';
$errorTitle = __($errorData[$errorCode]['title']);
$message = __($errorData[$errorCode]['msg']);
$title = $errorCode . ' - ' . $errorTitle;

// Filter only 7xx and 218/418 for the cycle
$funnyCodes = ['218','700','702','703','704','706','710','711','712','718','719','720','721','722','723','724','725','726','727','740','749','750','771','777','788'];
$randomFunnyCode = $funnyCodes[array_rand($funnyCodes)];

require 'includes/header.php';
?>

<style>
    .glitch { position: relative; font-size: clamp(5rem, 18vw, 12rem); font-weight: 900; line-height: 1; letter-spacing: 0.08em; font-family: 'Instrument Sans', sans-serif; color: #1e293b; will-change: transform; transform: translate3d(0, 0, 0); }
    .dark .glitch { color: #ffffff; }
    .glitch::before, .glitch::after { content: attr(data-text); position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; overflow: hidden; }
    .glitch::before { color: #3e88cd; left: 2px; text-shadow: -2px 0 #3e88cd; animation: glitch-blue 5s infinite step-end; opacity: 0.75; }
    .glitch::after { color: #6ba3a1; left: -2px; text-shadow: 2px 0 #6ba3a1; animation: glitch-teal 5s infinite step-end; opacity: 0.75; }
    @keyframes glitch-blue { 0%, 14%, 17%, 44%, 46.5%, 78%, 79%, 100% { clip-path: inset(0 0 0 0); transform: translate3d(2px, 0, 0); } 14.1% { clip-path: inset(0% 0 95% 0); transform: translate3d(-6px, 0, 0); } 15% { clip-path: inset(40% 0 45% 0); transform: translate3d(12px, 0, 0); } 45.1% { clip-path: inset(78% 0 8% 0); transform: translate3d(-10px, 0, 0); } }
    @keyframes glitch-teal { 0%, 16%, 18.2%, 46%, 48.2%, 80%, 81%, 100% { clip-path: inset(0 0 0 0); transform: translate3d(-2px, 0, 0); } 16.1% { clip-path: inset(5% 0 88% 0); transform: translate3d(8px, 0, 0); } 47.1% { clip-path: inset(88% 0 0% 0); transform: translate3d(14px, 0, 0); } }

    /* 218 FIRE (Text Only) */
    .fire-text { color: #ff5a00 !important; text-shadow: 0 -2px 4px #fff, 0 -4px 10px #ff0, 0 -10px 20px #ff8000, 0 -18px 40px #f00; animation: fire-flicker 0.1s infinite alternate; }
    @keyframes fire-flicker { 0% { text-shadow: 0 -2px 4px #fff, 0 -4px 10px #ff0, 0 -10px 20px #ff8000, 0 -18px 40px #f00; transform: translateY(0); } 100% { text-shadow: 0 -4px 6px #fff, 0 -6px 14px #ff0, 0 -8px 25px #ff8000, 0 -22px 45px #f00; transform: translateY(-1px); } }

    /* 404 STAR WARS HOLOGRAM - No scanlines/stripes */
    .hologram-text { color: #2c6aa0 !important; text-shadow: 0 0 8px rgba(44, 106, 160, 0.4), 0 0 20px rgba(44, 106, 160, 0.2); animation: holo-flicker 0.15s infinite; position: relative; }
    .dark .hologram-text { color: #4eeaff !important; text-shadow: 0 0 8px rgba(78, 234, 255, 0.8), 0 0 20px rgba(78, 234, 255, 0.5); }
    @keyframes holo-flicker { 0%, 100% { opacity: 0.95; transform: skew(0.5deg); } 50% { opacity: 1; transform: skew(-0.5deg); } 30% { opacity: 0.8; } }

    /* STAR WARS LOGO ANIMATION - SVG based for perfect outline and performance */
    #star-wars-intro { position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 1; transition: opacity 0.8s ease; pointer-events: none; }
    #star-wars-intro.fade-out { opacity: 0; }
    .sw-logo-svg { width: 90%; max-width: 1000px; height: auto; will-change: transform, opacity; transform: translate3d(0,0,0); animation: sw-recede 4.5s forwards linear; }
    .sw-svg-text { 
        fill: #000; 
        stroke: #FFE81F; 
        stroke-width: 2px; 
        paint-order: stroke fill;
        font-family: 'Instrument Sans', sans-serif; 
        font-size: 120px; 
        font-weight: 900; 
        text-transform: uppercase; 
        letter-spacing: -2px;
    }
    @keyframes sw-recede { 
        0% { transform: translate3d(0,0,0) scale(3.5); opacity: 0; } 
        10% { opacity: 1; }
        100% { transform: translate3d(0,0,0) scale(0.1); opacity: 0; } 
    }

    /* 711 STEAM */
    .steam{position:absolute;bottom:0;left:0;width:100%;height:100%;pointer-events:none;z-index:1;}
    .s-i{position:absolute;bottom:-50px;width:120px;height:120px;background:rgba(255,255,255,0.5);border-radius:50%;filter:blur(30px);animation:rise 4s infinite ease-out;will-change:transform,opacity;}
    @keyframes rise { 0% { transform: translateY(0) scale(1); opacity: 0; } 20% { opacity: 0.7; } 100% { transform: translateY(-110vh) scale(5); opacity: 0; } }

    /* 703 BOUNCE */
    .bored-container { position: fixed; inset: 0; overflow: hidden; pointer-events: none; z-index: 50; }
    #bouncing-box { position: absolute; pointer-events: auto; padding: 20px; text-align: center; width: max-content; }

    /* HOME BUTTON STYLE */
    .btn-home { display: inline-flex; items-center; justify-center; gap: 8px; px: 32px; py: 14px; border-radius: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; background: #3e88cd; color: #fff; }
    .btn-home:hover { background: #2c6aa0; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(62,136,205,0.3); }
    .dark .btn-home { background: white; color: #111827; }
    .dark .btn-home:hover { background: #e5e7eb; }

    /* UNKNOWN TEXT STYLE - Stealthy */
    .text-unknown { color: #9ca3af; font-size: 0.875rem; font-weight: 500; font-style: italic; cursor: default; text-decoration: none; transition: none; display: inline-block; margin-top: 1rem; }
    .text-unknown:hover { color: #9ca3af; text-decoration: none; }

    /* VARIOUS EFFECTS */
    <?php if($errorCode==='700'||$errorCode==='701'): ?> .glitch{animation:sag 4s infinite ease-in-out;}@keyframes sag{50%{transform:translate3d(0,20px,0) rotate(2deg);}}<?php endif; ?>
    <?php if($errorCode==='705'): ?> .exist{animation:p-f 6s ease-in-out infinite;}@keyframes p-f{0%,100%{opacity:1;filter:blur(0);} 50%{opacity:0.2;filter:blur(4px);}}<?php endif; ?>
    <?php if($errorCode==='706'): ?> .p-b{width:200px;height:20px;background:#eee;border-radius:10px;margin:20px auto;overflow:hidden;border:1px solid #ccc;}.p-f{width:0;height:100%;background:linear-gradient(90deg,#3e88cd,#6ba3a1);animation:load 10s forwards;}@keyframes load{to{width:100%;}}<?php endif; ?>
    <?php if($errorCode==='710'): ?> .php-w{position:absolute;background:#fff3f3;color:#d00;border:1px solid #fcc;padding:5px 10px;font-family:monospace;font-size:0.7rem;animation:php-fl 4s infinite;}@keyframes php-fl{0%,100%{opacity:1;}50%{opacity:0.3;}}<?php endif; ?>
    <?php if($errorCode==='718'): ?> .coffee-stain{position:absolute;top:50%;left:50%;width:0;height:0;background:radial-gradient(circle, #4b2c20 0%, transparent 70%);opacity:0.4;border-radius:50%;transform:translate(-50%, -50%);animation:spread 8s forwards;pointer-events:none;}@keyframes spread { to { width: 800px; height: 800px; opacity: 0.2; } }<?php endif; ?>
    <?php if($errorCode==='719'): ?> .glitch{animation:shake 0.1s infinite;}@keyframes shake{0%{transform:translate(2px,2px);}50%{transform:translate(-2px,-2px);}100%{transform:translate(2px,2px);}}<?php endif; ?>
    <?php if($errorCode==='720'): ?> .glitch{transform:rotate(180deg);}<?php endif; ?>
    <?php if($errorCode==='721'): ?> .glitch{filter:blur(5px);}<?php endif; ?>
    <?php if($errorCode==='722'): ?> .glitch{opacity:0.05;}<?php endif; ?>
    
    /* 727 PIXELATED EFFECT */
    <?php if($errorCode==='727'): ?> 
        body { image-rendering: pixelated; }
        .glitch { font-family: monospace !important; filter: contrast(150%) brightness(120%); text-shadow: 4px 4px 0px #000; }
        .bin-bg { position:absolute; inset:0; font-family:monospace; font-size:8px; color:rgba(0,255,0,0.1); overflow:hidden; pointer-events:none; }
    <?php endif; ?>

    /* NEW EFFECTS */
    <?php if($errorCode==='418'): ?> .glitch { transform: rotate(15deg); transition: transform 0.5s; } .glitch:hover { transform: rotate(35deg); } <?php endif; ?>
    <?php if($errorCode==='712'): ?> .msg-text { letter-spacing: -1px; filter: blur(2px); opacity: 0.5; } <?php endif; ?>
    <?php if($errorCode==='724'): ?> #content-wrap { pointer-events: none; filter: grayscale(1); } .text-unknown { pointer-events: auto; } <?php endif; ?>
    <?php if($errorCode==='725'): ?> * { font-family: "Comic Sans MS", "Comic Sans", cursive !important; } <?php endif; ?>
    <?php if($errorCode==='726'): ?> .glitch, h2, p { color: #10b981 !important; } .glitch::before, .glitch::after { display: none; } h2::after { content: " [FIXED]"; font-size: 0.5em; vertical-align: middle; } <?php endif; ?>

    <?php if($errorCode==='740'): ?> 
        .big-no { position:absolute; font-size: clamp(10rem, 40vw, 25rem); font-weight:900; color:#dc2626; top:50%; left:50%; transform:translate(-50%, -50%) scale(4); opacity: 0; z-index: 5; pointer-events: none; animation: slam 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        @keyframes slam { to { transform: translate(-50%, -50%) scale(1); opacity: 1; } } 
        .dark .big-no { color: #ef4444; }
    <?php endif; ?>

    <?php if($errorCode==='749'): ?> .alarm-bg{position:absolute;inset:0;animation:flash 0.4s infinite;pointer-events:none;z-index:0;opacity:0.2;}@keyframes flash{0%{background:red;} 50%{background:blue;} 100%{background:red;}}<?php endif; ?>
    <?php if($errorCode==='750'): ?> .loader{width:48px;height:48px;border:5px solid #3e88cd;border-bottom-color:transparent;border-radius:50%;display:inline-block;animation:rot 1s linear infinite;}@keyframes rot{to{transform:rotate(360deg);}}<?php endif; ?>
    <?php if($errorCode==='797'): ?> .egg{font-size:5rem;display:inline-block;animation:spin 3s linear infinite;}@keyframes spin{to{transform:rotate(360deg);}}<?php endif; ?>

    /* 771 FALLING CACTI */
    @keyframes fall { 0% { transform: translateY(-10vh) rotate(0deg); opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } 100% { transform: translateY(110vh) rotate(360deg); opacity: 0; } }

    /* 788 KABOOM */
    <?php if($errorCode==='788'): ?>
    #timer-display { font-size: 5rem; font-weight: 900; color: #ef4444; }
    .particle { position: absolute; pointer-events: none; z-index: 100; border-radius: 2px; }
    @keyframes explode {
        to { transform: translate(var(--tx), var(--ty)) rotate(var(--tr)); opacity: 0; }
    }
    .fly-away { animation: explode 2s forwards ease-out !important; }
    <?php endif; ?>

    /* 777 SLOT MACHINE */
    <?php if($errorCode==='777'): ?>
    .slots-container { background: #222; border: 4px solid #f59e0b; border-radius: 12px; padding: 10px; display: inline-block; box-shadow: 0 0 20px rgba(245,158,11,0.4); margin-bottom: 2rem; position: relative; z-index: 10; }
    .slot-row { display: flex; gap: 6px; margin-bottom: 10px; background: #000; padding: 6px; border-radius: 6px; }
    .slot-reel { width: 45px; height: 45px; background: #fff; border-radius: 4px; display: flex; items-center; justify-center; font-size: 1.5rem; overflow: hidden; color: #000; }
    .slot-btn { background: linear-gradient(to bottom, #ef4444, #991b1b); color: white; border: none; padding: 6px 20px; border-radius: 40px; font-weight: 900; font-size: 0.9rem; cursor: pointer; text-transform: uppercase; box-shadow: 0 3px 0 #7f1d1d; transition: all 0.1s; position: relative; z-index: 20; }
    .slot-btn:active { transform: translateY(2px); box-shadow: 0 1px 0 #7f1d1d; }
    .slot-btn:disabled { opacity: 0.5; cursor: not-allowed; }
    .slot-msg { font-weight: 900; height: 1.25rem; margin-top: 6px; font-size: 0.8rem; }
    .win-text { color: #10b981; animation: flash-green 0.5s infinite; }
    .lose-text { color: #ef4444; }
    @keyframes flash-green { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }

    /* JACKPOT GOLD THEME & COINS */
    .jackpot-active { background: linear-gradient(135deg, #f59e0b 0%, #fef3c7 50%, #f59e0b 100%) !important; transition: background 2s ease; }
    .jackpot-active .glitch { color: #92400e !important; }
    .jackpot-active .msg-text { color: #92400e !important; font-weight: 600; }
    .coin { position: fixed; top: -50px; font-size: 2rem; pointer-events: none; z-index: 1000; animation: coin-fall 3s linear forwards; }
    @keyframes coin-fall {
        0% { transform: translateY(0) rotate(0deg); opacity: 1; }
        100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
    }
    <?php endif; ?>
</style>

<?php if($errorCode === '404'): ?>
<div id="star-wars-intro">
    <svg class="sw-logo-svg" viewBox="0 0 800 200">
        <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" class="sw-svg-text">Star Wars</text>
    </svg>
</div>
<script>
    setTimeout(() => {
        const intro = document.getElementById('star-wars-intro');
        if(intro) {
            intro.classList.add('fade-out');
            setTimeout(() => intro.style.display = 'none', 800);
        }
    }, 4000);
</script>
<?php endif; ?>

<div id="error-body-wrapper" class="relative min-h-screen flex flex-col items-center justify-center text-center px-4 overflow-hidden">
    
    <?php if($errorCode==='702'): ?> <div class="absolute inset-0 pointer-events-none overflow-hidden"><?php $ems=['🤔','😭','😅','😱','🙄','🔥','💻','⚠️']; for($i=0;$i<25;$i++) echo '<div class="absolute" style="left:'.rand(0,95).'%; top:-10vh; font-size:2rem; animation:fall '.(rand(3,6)).'s linear infinite; animation-delay:'.(rand(0,50)/10).'s">'.$ems[array_rand($ems)].'</div>'; ?></div><?php endif; ?>
    <?php if($errorCode==='771'): ?> <div class="absolute inset-0 pointer-events-none overflow-hidden"><?php for($i=0;$i<30;$i++) echo '<div class="absolute" style="left:'.rand(0,95).'%; top:-10vh; font-size:'.(rand(1,3)).'rem; animation:fall '.(rand(4,8)).'s linear infinite; animation-delay:'.(rand(0,80)/10).'s">🌵</div>'; ?></div><?php endif; ?>
    <?php if($errorCode==='711'): ?> <div class="steam"><?php for($i=0;$i<20;$i++) echo '<div class="s-i" style="left:'.rand(0,100).'%;animation-delay:'.(rand(0,60)/10).'s"></div>'; ?></div><?php endif; ?>
    <?php if($errorCode==='718'): ?> <div class="coffee-stain"></div><?php endif; ?>
    <?php if($errorCode==='727'): ?> <div class="bin-bg"><?php for($i=0;$i<40;$i++) echo str_repeat(rand(0,1), 150) . "<br>"; ?></div><?php endif; ?>
    <?php if($errorCode==='740'): ?> <div class="big-no">NO</div><?php endif; ?>
    <?php if($errorCode==='749'): ?> <div class="alarm-bg"></div><?php endif; ?>
    <?php if($errorCode==='710'): ?> <?php $ws=["Warning: Undefined variable \$hope","Fatal error: Uncaught Exception: 'Everything is broken'","Notice: Trying to access array offset on value of type null"]; for($i=0;$i<6;$i++) echo '<div class="php-w" style="top:'.rand(5,90).'%;left:'.rand(5,80).'%">'.$ws[array_rand($ws)].'</div>'; ?><?php endif; ?>

    <!-- DVD Bounce for 703 -->
    <?php if($errorCode === '703'): ?><div class="bored-container"><div id="bouncing-box" style="visibility: hidden;"><?php endif; ?>

    <div id="content-wrap" x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)" :class="shown ? 'reveal-visible' : 'reveal-enter'" class="relative z-10 transition-all duration-1000 <?=$errorCode==='705'?'exist':''?>">

        <!-- SLOT MACHINE FOR 777 (Positioned above the 777 text) -->
        <?php if($errorCode==='777'): ?>
        <div class="mb-6 flex justify-center">
            <div class="slots-container">
                <div class="slot-row">
                    <div id="reel1" class="slot-reel">❓</div>
                    <div id="reel2" class="slot-reel">❓</div>
                    <div id="reel3" class="slot-reel">❓</div>
                </div>
                <button id="spin-btn" class="slot-btn" onclick="spinSlots()">SPIN</button>
                <div id="slot-msg" class="slot-msg"></div>
            </div>
        </div>
        <?php endif; ?>

        <?php if($errorCode==='750'): ?><div class="loader mb-4"></div><?php endif; ?>
        <?php if($errorCode==='788'): ?><div id="timer-display" class="mb-4">5</div><?php endif; ?>

        <div class="relative mb-4 inline-block explode-target">
            <h1 class="glitch <?= $errorCode==='218' ? 'fire-text' : ($errorCode==='404' ? 'hologram-text' : '') ?>" data-text="<?= e($errorCode) ?>"><?= e($errorCode) ?></h1>
        </div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-widest uppercase text-brand-blue-500 dark:text-brand-blue-300 mb-4 <?= $errorCode==='218' ? 'fire-text' : ($errorCode==='404' ? 'hologram-text' : '') ?> explode-target"><?= e($errorTitle) ?></h2>
        
        <?php if($errorCode==='706'): ?><div class="text-xs text-gray-400 mb-1">Deleting your account...</div><div class="p-b"><div class="p-f"></div></div><?php endif; ?>
        <?php if($errorCode==='704'): ?><div class="mb-4"><input type="text" id="please-input" placeholder="Type 'please'..." class="px-3 py-1 border rounded text-sm dark:bg-gray-800 dark:border-gray-700 outline-none focus:ring-2 focus:ring-brand-blue-500"></div><?php endif; ?>

        <p class="msg-text text-base sm:text-lg text-gray-500 dark:text-gray-400 leading-relaxed max-w-md mx-auto mb-10 font-light <?= $errorCode==='218' ? 'fire-text' : ($errorCode==='404' ? 'hologram-text' : '') ?> explode-target">
            <?php if($errorCode==='712'): ?>
                <?= str_replace([' ', 'a', 'e', 'i', 'o', 'u'], [' ', '█', '█', '█', '█', '█'], e($message)) ?>
            <?php else: ?>
                <?= e($message) ?>
            <?php endif; ?>
        </p>
        
        <div class="flex flex-col items-center justify-center explode-target">
            <?php if ($errorCode === '701'): ?>
            <a href="javascript:history.back()" class="btn-home px-8 py-3.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Go Back
            </a>
            <?php else: ?>
            <a id="home-btn" href="<?= e($basePath) ?>/" class="btn-home px-8 py-3.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                <?= e($errorCode === '404' ? 'This is the way' : __('Back to Home')) ?>
            </a>
            <?php endif; ?>

            <?php if ($errorCode !== '418' && $errorCode !== '701' && ($errorCode === '404' || in_array($errorCode, $funnyCodes))): ?>
            <a href="<?= e($basePath) ?>/error.php?code=<?= e($randomFunnyCode) ?>" class="text-unknown">
                <?= e(__('Or explore the unknown...')) ?>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if($errorCode === '703'): ?></div></div><?php endif; ?>
</div>

<!-- SCRIPTS -->

<?php if($errorCode==='704'): ?>
<script>
    document.getElementById('please-input').addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && e.target.value.toLowerCase() === 'please') {
            window.location.href = '<?= $basePath ?>/';
        }
    });
</script>
<?php endif; ?>

<?php if($errorCode==='706'): ?>
<script>
    setTimeout(() => {
        window.location.href = '<?= $basePath ?>/';
    }, 10000);
</script>
<?php endif; ?>

<?php if($errorCode==='723'): ?>
<script>
    const btn = document.getElementById('home-btn');
    btn.style.position = 'relative';
    btn.addEventListener('mouseover', () => {
        btn.style.left = Math.random() * 200 - 100 + 'px';
        btn.style.top = Math.random() * 200 - 100 + 'px';
    });
</script>
<?php endif; ?>

<?php if($errorCode==='703'): ?>
<script>
    window.addEventListener('load', () => {
        const box = document.getElementById('bouncing-box');
        box.style.visibility = 'visible';
        let xSpeed = 2, ySpeed = 2;
        let x = Math.random() * (window.innerWidth - 400);
        let y = Math.random() * (window.innerHeight - 400);
        function animate() {
            const width = box.offsetWidth, height = box.offsetHeight;
            if (x + width >= window.innerWidth || x <= 0) xSpeed *= -1;
            if (y + height >= window.innerHeight || y <= 0) ySpeed *= -1;
            x += xSpeed; y += ySpeed;
            box.style.transform = `translate3d(${x}px, ${y}px, 0)`;
            requestAnimationFrame(animate);
        }
        animate();
    });
</script>
<?php endif; ?>

<?php if($errorCode==='707'): ?>
<canvas id="matrix" style="position:absolute;inset:0;opacity:0.1;pointer-events:none;"></canvas>
<script>
    const c=document.getElementById('matrix'),ctx=c.getContext('2d');
    c.width=window.innerWidth;c.height=window.innerHeight;
    const l='01',s=16,cols=c.width/s,ds=Array(Math.floor(cols)).fill(1);
    function d(){ctx.fillStyle='rgba(0,0,0,0.05)';ctx.fillRect(0,0,c.width,c.height);ctx.fillStyle='#0F0';ctx.font=s+'px monospace';ds.forEach((y,i)=>{const t=l[Math.floor(Math.random()*l.length)];ctx.fillText(t,i*s,y*s);if(y*s>c.height&&Math.random()>0.975)ds[i]=0;ds[i]++;});}
    setInterval(d,33);
</script>
<?php endif; ?>

<?php if($errorCode==='788'): ?>
<script>
    let count = 5;
    const timer = document.getElementById('timer-display');
    const interval = setInterval(() => {
        count--;
        timer.innerText = count;
        if (count <= 0) {
            clearInterval(interval);
            explode();
        }
    }, 1000);

    function explode() {
        timer.style.display = 'none';
        const targets = document.querySelectorAll('.explode-target');
        const colors = ['#ef4444', '#f59e0b', '#3b82f6', '#10b981', '#ffffff'];
        
        targets.forEach(el => {
            el.classList.add('fly-away');
            const rect = el.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const centerY = rect.top + rect.height / 2;
            
            el.style.setProperty('--tx', (Math.random() * 2000 - 1000) + 'px');
            el.style.setProperty('--ty', (Math.random() * 2000 - 1000) + 'px');
            el.style.setProperty('--tr', (Math.random() * 720 - 360) + 'deg');

            // Create particles
            for (let i = 0; i < 20; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.width = Math.random() * 10 + 5 + 'px';
                p.style.height = p.style.width;
                p.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                p.style.left = centerX + 'px';
                p.style.top = centerY + 'px';
                
                const tx = (Math.random() * 2000 - 1000);
                const ty = (Math.random() * 2000 - 1000);
                const tr = (Math.random() * 720 - 360);
                
                p.style.setProperty('--tx', tx + 'px');
                p.style.setProperty('--ty', ty + 'px');
                p.style.setProperty('--tr', tr + 'deg');
                p.style.animation = 'explode 1.5s forwards ease-out';
                
                document.body.appendChild(p);
                setTimeout(() => p.remove(), 2000);
            }
        });

        setTimeout(() => {
            window.location.href = '<?= $basePath ?>/error.php?code=<?= $randomFunnyCode ?>';
        }, 2000);
    }
</script>
<?php endif; ?>

<?php if($errorCode==='777'): ?>
<script>
    const symbols = ['🍒', '🍋', '🍇', '🔔', '💎', '7️⃣'];
    function spinSlots() {
        const btn = document.getElementById('spin-btn');
        const msg = document.getElementById('slot-msg');
        btn.disabled = true;
        msg.innerText = 'Spinning...';
        msg.className = 'slot-msg';

        let spins = 0;
        const interval = setInterval(() => {
            document.getElementById('reel1').innerText = symbols[Math.floor(Math.random() * symbols.length)];
            document.getElementById('reel2').innerText = symbols[Math.floor(Math.random() * symbols.length)];
            document.getElementById('reel3').innerText = symbols[Math.floor(Math.random() * symbols.length)];
            spins++;
            if (spins > 20) {
                clearInterval(interval);
                checkWin();
            }
        }, 50);
    }

    function checkWin() {
        const r1 = document.getElementById('reel1').innerText;
        const r2 = document.getElementById('reel2').innerText;
        const r3 = document.getElementById('reel3').innerText;
        const btn = document.getElementById('spin-btn');
        const msg = document.getElementById('slot-msg');

        if (r1 === r2 && r2 === r3) {
            msg.innerText = 'YOU WIN! JACKPOT!';
            msg.className = 'slot-msg win-text';
            triggerJackpot();
        } else {
            msg.innerText = 'YOU LOSE, TRY AGAIN';
            msg.className = 'slot-msg lose-text';
        }
        btn.disabled = false;
    }

    function triggerJackpot() {
        const wrapper = document.getElementById('error-body-wrapper');
        wrapper.classList.add('jackpot-active');
        
        // Rain coins
        for (let i = 0; i < 100; i++) {
            setTimeout(() => {
                const coin = document.createElement('div');
                coin.className = 'coin';
                coin.innerText = ['🪙', '💰', '✨', '💎'][Math.floor(Math.random() * 4)];
                coin.style.left = Math.random() * 100 + 'vw';
                coin.style.animationDuration = (Math.random() * 2 + 1) + 's';
                document.body.appendChild(coin);
                setTimeout(() => coin.remove(), 3000);
            }, i * 50);
        }
    }
</script>
<?php endif; ?>

        </main>
    </div>
</body>
</html>
