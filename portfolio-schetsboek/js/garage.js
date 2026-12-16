// ─────────────────────────────────────────────────────────────────────────────
// Night garage (home hero): Kay's 3D-printed Porsche 911 in a small garage.
//   - prints itself layer by layer once the page has loaded (269 layers, like
//     1_carrosserie.gcode), slow and continuous
//   - headlights: soft spotlights on the floor, a faint beam in the air, warm lenses
//   - light mode: the garage tubes are on and the headlights off; dark mode: a dark garage
//     with the headlights on
//   - opts.room === false: no garage, a transparent canvas on the page (sketchbook home)
//   - anchors(): screen positions of the plate, a headlight, a wheel and the roof (for notes)
//   - pick(x, y): which part is under the pointer ('lamp', 'tail', 'plate', 'wheel', 'body')
//   - hop(), spin(), flashLamps('head' | 'tail'): small playful animations on click
//   - smooth: no post-processing, no material changes after start (no shader
//     recompiles), static shadows, renders only when something changes
// Model: /models/porsche.glb (assembled from Kay's print STLs).
// ─────────────────────────────────────────────────────────────────────────────
import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { MeshoptDecoder } from 'three/addons/libs/meshopt_decoder.module.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

// Colours come from css/tokens.css (--car-*), so the scene uses the same design system as the page.
const tok = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();

export const LAYERS = 269;
// car coordinates (mm; X right seen from the rear, Y = towards the rear, Z = up) -> scene (m)
const G = (x, y, z) => new THREE.Vector3(x, z + 7.825, -y - 1.17).multiplyScalar(0.001);
const easeInOut = (t) => (t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2);

export async function createGarage(canvas, opts = {}) {
  // WebGL without a graphics card (hardware acceleration off, no driver): the CPU draws every
  // pixel, so each frame costs ±70 ms and the whole page stutters. Then: no anti-aliasing, fewer pixels.
  const software = (() => {
    try {
      const gl = document.createElement('canvas').getContext('webgl2');
      const ext = gl && gl.getExtension('WEBGL_debug_renderer_info');
      const name = ext ? gl.getParameter(ext.UNMASKED_RENDERER_WEBGL) : '';
      gl?.getExtension('WEBGL_lose_context')?.loseContext();
      return /swiftshader|basic render|llvmpipe|software/i.test(name);
    } catch { return false; }
  })();
  const lowPower = software || innerWidth < 640 || (navigator.hardwareConcurrency || 8) <= 4;
  const room = opts.room !== false;
  const renderer = new THREE.WebGLRenderer({ canvas, antialias: !software, alpha: !room, powerPreference: 'high-performance' });
  if (!room) renderer.setClearColor(0x000000, 0);
  let pixelRatio = software ? 0.8 : Math.min(devicePixelRatio, lowPower ? 1 : 1.25); // fewer pixels = smoother
  renderer.setPixelRatio(pixelRatio);
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.shadowMap.enabled = room && !lowPower;
  renderer.shadowMap.type = THREE.PCFShadowMap; // cheaper than soft shadows, looks the same at this size
  renderer.shadowMap.autoUpdate = false; // static scene: shadows are redrawn only when the light changes
  renderer.localClippingEnabled = true;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(30, 1, 0.01, 20);
  const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---------- garage ----------
  const ROOM = { w: 1.6, d: 1.6, h: 0.55 };
  const concrete = (() => {
    const c = document.createElement('canvas');
    c.width = c.height = 512;
    const g = c.getContext('2d');
    g.fillStyle = tok('--car-plate');
    g.fillRect(0, 0, 512, 512);
    const img = g.getImageData(0, 0, 512, 512);
    for (let i = 0; i < img.data.length; i += 4) {
      const n = (Math.random() - 0.5) * 22;
      img.data[i] += n; img.data[i + 1] += n; img.data[i + 2] += n;
    }
    g.putImageData(img, 0, 0);
    g.strokeStyle = 'rgba(40,40,40,0.45)';
    g.lineWidth = 2;
    g.beginPath(); g.moveTo(256, 0); g.lineTo(256, 512); g.moveTo(0, 256); g.lineTo(512, 256); g.stroke();
    const t = new THREE.CanvasTexture(c);
    t.wrapS = t.wrapT = THREE.RepeatWrapping;
    t.repeat.set(4, 4);
    t.colorSpace = THREE.SRGBColorSpace;
    t.anisotropy = 4;
    return t;
  })();
  const floorMat = new THREE.MeshStandardMaterial({ map: concrete, roughness: 0.8, metalness: 0, envMapIntensity: 0 });
  const floor = new THREE.Mesh(new THREE.PlaneGeometry(ROOM.w, ROOM.d), floorMat);
  floor.rotation.x = -Math.PI / 2;
  floor.receiveShadow = true;
  if (room) scene.add(floor);

  const wallMat = new THREE.MeshStandardMaterial({ color: tok('--car-wall'), roughness: 0.95, envMapIntensity: 0 });
  const wall = (w, h, pos, rotY) => {
    const m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), wallMat);
    m.position.copy(pos);
    m.rotation.y = rotY;
    m.receiveShadow = true;
    if (room) scene.add(m);
  };
  wall(ROOM.w, ROOM.h, new THREE.Vector3(0, ROOM.h / 2, -ROOM.d / 2), 0);
  wall(ROOM.d, ROOM.h, new THREE.Vector3(-ROOM.w / 2, ROOM.h / 2, 0), Math.PI / 2);
  wall(ROOM.d, ROOM.h, new THREE.Vector3(ROOM.w / 2, ROOM.h / 2, 0), -Math.PI / 2);
  const ceiling = new THREE.Mesh(new THREE.PlaneGeometry(ROOM.w, ROOM.d), wallMat);
  ceiling.rotation.x = Math.PI / 2;
  ceiling.position.y = ROOM.h;
  if (room) scene.add(ceiling);
  const lineMat = new THREE.MeshStandardMaterial({ color: tok('--car-gold'), roughness: 0.8, envMapIntensity: 0 });
  for (const x of [0.09, -0.09]) {
    const line = new THREE.Mesh(new THREE.PlaneGeometry(0.008, 0.5), lineMat);
    line.rotation.x = -Math.PI / 2;
    line.position.set(x, 0.0005, 0.02);
    if (room) scene.add(line);
  }

  // fluorescent tubes (light mode)
  const tubeMat = new THREE.MeshStandardMaterial({ color: tok('--car-tube'), emissive: tok('--car-tube-glow'), emissiveIntensity: 0 });
  for (const x of [-0.25, 0.25]) {
    const m = new THREE.Mesh(new THREE.CylinderGeometry(0.008, 0.008, 0.5, 12), tubeMat);
    m.rotation.x = Math.PI / 2;
    m.position.set(x, ROOM.h - 0.02, 0);
    if (room) scene.add(m);
  }
  const roomLight = new THREE.HemisphereLight(tok('--car-tube-glow'), tok('--car-ground'), 0);
  const tubeLight = new THREE.DirectionalLight(tok('--car-tube-glow'), 0);
  tubeLight.position.set(0.1, ROOM.h, 0.15);
  // night: a little cold light, plus a narrow spot that draws the car's outline
  const night = new THREE.DirectionalLight(tok('--car-moon'), 0.3);
  night.position.set(-0.6, 0.4, 0.3);
  const nightFill = new THREE.AmbientLight(tok('--car-night'), 0.12);
  const rim = new THREE.SpotLight(tok('--car-rim-light'), 3, 2, 0.22, 0.9, 1.2);
  rim.position.set(0.15, 0.5, -0.45);
  rim.target.position.set(0, 0.02, 0);
  scene.add(roomLight, tubeLight, night, nightFill, rim, rim.target);

  // ---------- car ----------
  const gltf = await new GLTFLoader().setMeshoptDecoder(MeshoptDecoder).loadAsync(opts.src);
  const car = gltf.scene;
  scene.add(car);
  car.updateMatrixWorld(true);
  const box = new THREE.Box3().setFromObject(car);
  const height = box.max.y - box.min.y;

  // print: everything above the "nozzle" is clipped; a thin band below it glows like fresh plastic.
  // The materials keep these settings for good (clipping far above the car once printed), so the
  // shaders never need to recompile mid-animation.
  const cut = new THREE.Plane(new THREE.Vector3(0, -1, 0), 10);
  const bandTop = new THREE.Plane(new THREE.Vector3(0, -1, 0), 10);
  const bandBottom = new THREE.Plane(new THREE.Vector3(0, 1, 0), -10);
  const bandMat = new THREE.MeshBasicMaterial({ color: tok('--car-band'), clippingPlanes: [bandTop, bandBottom], side: THREE.DoubleSide });
  const meshes = [], named = {}, bands = [];
  car.traverse((o) => { if (o.isMesh) meshes.push(o); });
  for (const o of meshes) {
    o.geometry.computeVertexNormals();
    o.castShadow = true;
    o.receiveShadow = true;
    o.material.side = THREE.DoubleSide; // the inside wall shows while printing
    o.material.clippingPlanes = [cut];
    named[o.material.name] = o.material;
    const b = new THREE.Mesh(o.geometry, bandMat);
    b.visible = false;
    o.add(b);
    bands.push(b);
  }
  const paint = named.paint;
  paint.color.set(tok('--car-paint'));
  paint.roughness = 0.38;
  paint.metalness = 0.4;

  if (!room) {
    const c = document.createElement('canvas');
    c.width = c.height = 128;
    const g = c.getContext('2d');
    const r = g.createRadialGradient(64, 64, 0, 64, 64, 64);
    r.addColorStop(0, 'rgba(0,0,0,0.45)');
    r.addColorStop(1, 'rgba(0,0,0,0)');
    g.fillStyle = r;
    g.fillRect(0, 0, 128, 128);
    const shadow = new THREE.Mesh(new THREE.PlaneGeometry(0.13, 0.26), new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(c), transparent: true, depthWrite: false }));
    shadow.rotation.x = -Math.PI / 2;
    shadow.position.set(0, 0.0005, -0.001);
    scene.add(shadow);
  }

  const pmrem = new THREE.PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture; // highlights on the black paint
  scene.environmentIntensity = 0.35;

  // ---------- headlights ----------
  // lens centres (from the fitted lenses) and the direction they shine: forward, slightly down
  const lamps = [G(32.8, -81.4, 24.8), G(-32.8, -81.4, 24.8)];
  const aim = new THREE.Vector3(0, -0.09, 1).normalize();
  const head = named.headlight, tail = named.taillight;
  const lensOff = new THREE.Color(tok('--car-lens-off')), lensOn = new THREE.Color(tok('--car-lens-on'));
  head.emissive.set(tok('--car-lamp'));
  const spots = lamps.map((p, i) => {
    // soft, wide cone: a long light pool on the floor instead of a hard white blob
    const s = new THREE.SpotLight(tok('--car-lamp'), 0, 1.6, 0.42, 0.9, 1.8);
    s.position.copy(p).addScaledVector(aim, 0.006);
    s.target.position.copy(p).addScaledVector(aim, 1);
    s.castShadow = !lowPower && i === 0;
    s.shadow.mapSize.set(512, 512);
    s.shadow.bias = -0.0005;
    scene.add(s, s.target);
    return s;
  });
  // the beam in the air: a long, narrow cone that fades along its length and at its edges
  const beamMat = new THREE.ShaderMaterial({
    transparent: true, depthWrite: false, blending: THREE.AdditiveBlending, side: THREE.DoubleSide,
    uniforms: { uStrength: { value: 0 }, uColor: { value: new THREE.Color(tok('--car-lamp')) } },
    vertexShader: `varying float vAlong; varying vec3 vN; varying vec3 vV;
      void main(){ vAlong = uv.y; vec4 mv = modelViewMatrix * vec4(position,1.0);
        vN = normalize(normalMatrix*normal); vV = normalize(-mv.xyz); gl_Position = projectionMatrix*mv; }`,
    fragmentShader: `uniform float uStrength; uniform vec3 uColor; varying float vAlong; varying vec3 vN; varying vec3 vV;
      void main(){
        float along = smoothstep(0.0, 1.0, vAlong) * pow(vAlong, 1.5); // strongest at the lamp
        float core = pow(abs(dot(vN, vV)), 2.5);                         // soft edges
        gl_FragColor = vec4(uColor, along * core * 0.16 * uStrength); }`,
  });
  for (const p of lamps) {
    const len = 0.75;
    const g = new THREE.ConeGeometry(0.11, len, 48, 1, true);
    g.translate(0, -len / 2, 0); // tip at the lamp
    const m = new THREE.Mesh(g, beamMat);
    m.position.copy(p);
    m.lookAt(p.clone().add(aim));
    m.rotateX(-Math.PI / 2);
    scene.add(m);
  }
  // a small warm glow just in front of each lens
  const glowTex = (() => {
    const c = document.createElement('canvas');
    c.width = c.height = 64;
    const g = c.getContext('2d');
    const r = g.createRadialGradient(32, 32, 0, 32, 32, 32);
    r.addColorStop(0, 'rgba(255,244,224,0.9)');
    r.addColorStop(0.25, 'rgba(255,233,196,0.35)');
    r.addColorStop(1, 'rgba(255,233,196,0)');
    g.fillStyle = r;
    g.fillRect(0, 0, 64, 64);
    return new THREE.CanvasTexture(c);
  })();
  const glows = lamps.map((p) => {
    const sp = new THREE.Sprite(new THREE.SpriteMaterial({ map: glowTex, blending: THREE.AdditiveBlending, depthWrite: false, transparent: true, opacity: 0 }));
    sp.position.copy(p).addScaledVector(aim, 0.006);
    sp.scale.setScalar(0.016);
    scene.add(sp);
    return sp;
  });
  const tailGlow = new THREE.PointLight(tok('--car-brake'), 0, 0.1, 2);
  tailGlow.position.copy(G(0, 100, 27));
  scene.add(tailGlow);

  // ---------- light levels (0..1), eased ----------
  const white = new THREE.Color(tok('--car-floor-day')), floorNight = new THREE.Color(tok('--car-floor-night'));
  const wallDay = new THREE.Color(tok('--car-wall-day')), wallNight = new THREE.Color(tok('--car-wall-night'));
  let level = 0, lastShadowKey = '', printing = false;
  let flash = { head: 0, tail: 0 }; // 0..1 extra light while flashing (click on a lamp)
  function applyLights() {
    const r = level;      // garage tubes: on in light mode
    const h = 1 - level;  // headlights: on in dark mode
    const hh = Math.max(h, flash.head), ht = Math.max(h, flash.tail);
    head.emissiveIntensity = hh * 2.2;
    head.color.copy(lensOff).lerp(lensOn, hh);
    tail.emissiveIntensity = ht * 2.6;
    spots.forEach((s) => (s.intensity = h * 7));
    beamMat.uniforms.uStrength.value = room ? h : 0;
    // the halo only makes sense in the garage; on paper it floats beside the far lamp
    glows.forEach((g) => (g.material.opacity = printing || !room ? 0 : h));
    tailGlow.intensity = printing ? 0 : h * 0.02;
    tubeMat.emissiveIntensity = r * 3;
    roomLight.intensity = room ? r * 1.6 : 0.5 + r * 1.1;
    tubeLight.intensity = r * 1.8;
    night.intensity = 0.3 * (1 - r);
    nightFill.intensity = 0.12 * (1 - r) + 0.05;
    rim.intensity = 3 * (1 - r) + 0.6;
    floorMat.color.copy(floorNight).lerp(white, r);
    wallMat.color.copy(wallNight).lerp(wallDay, r);
    scene.environmentIntensity = 0.35 + r * 0.45;
    // shadows: redraw at most every 10 % of change (cheap, still smooth)
    const key = (Math.round(h * 10) / 10) + '/' + (Math.round(r * 10) / 10);
    if (key !== lastShadowKey) { renderer.shadowMap.needsUpdate = true; lastShadowKey = key; }
  }

  // ---------- camera: front three-quarter, car beside the text ----------
  const centre = box.getCenter(new THREE.Vector3());
  const viewDir = new THREE.Vector3(0.95, 0.32, 1).normalize();
  let narrow = false;
  function placeCamera() {
    camera.position.copy(centre).addScaledVector(viewDir, room ? (narrow ? 0.4 : 0.42) : 0.36);
    camera.lookAt(centre);
    const w = renderer.domElement.width, h = renderer.domElement.height;
    if (narrow || !room) camera.clearViewOffset();
    else camera.setViewOffset(w, h, -w * 0.22, 0, w, h);
  }
  function resize() {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    if (!w || !h) return;
    narrow = w < 768;
    renderer.setSize(w, h, false);
    renderer.shadowMap.needsUpdate = true;
    camera.aspect = w / h;
    camera.fov = room ? (narrow ? 40 : 30) : 30;
    camera.updateProjectionMatrix();
    dirty = true;
  }
  new ResizeObserver(resize).observe(canvas);

  // ---------- render loop: only when something changed ----------
  let dirty = true, running = true, visible = true;
  const frameTimes = [];
  let last = performance.now();
  function loop(now = performance.now()) {
    if (!running) return;
    const dt = now - last;
    last = now;
    if (dirty && visible) {
      placeCamera();
      applyLights();
      renderer.render(scene, camera);
      dirty = false;
      // slow device? fewer pixels and no shadows
      if (frameTimes.length < 40) {
        frameTimes.push(dt);
        if (frameTimes.length === 40) {
          const median = [...frameTimes].sort((a, b) => a - b)[20];
          if (median > 22 && pixelRatio > 1) {
            pixelRatio = 1;
            renderer.setPixelRatio(1);
            resize();
          }
        }
      }
    }
    requestAnimationFrame(loop);
  }
  document.addEventListener('visibilitychange', () => {
    running = !document.hidden;
    if (running) { dirty = true; last = performance.now(); requestAnimationFrame(loop); }
  });
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) dirty = true; }).observe(canvas);

  function tween(dur, fn) {
    if (reduced() || !dur) { fn(1); dirty = true; return Promise.resolve(); }
    return new Promise((res) => {
      const s = performance.now();
      const step = (t) => {
        const k = Math.min(1, (t - s) / dur);
        fn(k);
        dirty = true;
        if (k < 1) requestAnimationFrame(step); else res();
      };
      requestAnimationFrame(step);
    });
  }

  // lights fade together with the page colours (same duration as js/lights.js)
  let fadeId = 0;
  function fadeLights(on, dur = 600) {
    const id = ++fadeId, from = level, to = on ? 1 : 0;
    return tween(dur, (k) => { if (id === fadeId) level = from + (to - from) * easeInOut(k); });
  }
  // now = draw in this same frame (the cross-fade takes its snapshot right after)
  function setLights(on, now = false) {
    fadeId++;
    level = on ? 1 : 0;
    dirty = true;
    if (now && visible) { placeCamera(); applyLights(); renderer.render(scene, camera); dirty = false; }
  }

  // ---------- print: continuous, eased, ±4.5 s ----------
  async function print(duration = 4500) {
    if (printing) return;
    if (reduced()) { cut.constant = 10; dirty = true; return; }
    printing = true;
    bands.forEach((b) => (b.visible = true));
    await tween(duration, (k) => {
      const e = easeInOut(k);
      const y = box.min.y + e * height;
      cut.constant = y;
      bandTop.constant = y;
      bandBottom.constant = -(y - (height / LAYERS) * 2);
      opts.onLayer?.(Math.max(1, Math.round(e * LAYERS)));
    });
    bands.forEach((b) => (b.visible = false));
    cut.constant = 10; // printed: the clip plane sits far above the car
    printing = false;
    dirty = true;
  }

  // compile every shader once, up front (with the print band visible), so nothing stutters later
  placeCamera();
  bands.forEach((b) => (b.visible = true));
  await renderer.compileAsync(scene, camera);
  bands.forEach((b) => (b.visible = false));
  cut.constant = reduced() ? 10 : box.min.y; // hidden until it prints

  resize();
  requestAnimationFrame(loop);
  // screen positions (px, relative to the canvas) of a few parts, for handwritten notes
  const anchorPts = {
    // the camera looks at the car's +X side: use the near headlight and the near front wheel
    plate: G(0, -105.5, 6.7), lamp: lamps[0], lamp2: lamps[1], wheel: G(42, -59.75, 7.25), roof: G(0, 10, 50), tail: G(0, 104, 27),
  };
  function anchors() {
    placeCamera();
    camera.updateMatrixWorld();
    const w = canvas.clientWidth, h = canvas.clientHeight, out = {};
    for (const [k, v] of Object.entries(anchorPts)) {
      const p = v.clone().project(camera);
      out[k] = { x: ((p.x + 1) / 2) * w, y: ((1 - p.y) / 2) * h };
    }
    return out;
  }

  // ---------- play: which part is under the pointer, and small animations ----------
  const ray = new THREE.Raycaster(), ndc = new THREE.Vector2();
  const parts = { headlight: 'lamp', taillight: 'tail', plate: 'plate', 'plate-text': 'plate', tyre: 'wheel', gold: 'wheel', disc: 'wheel', calliper: 'wheel' };
  function pick(clientX, clientY) {
    const r = canvas.getBoundingClientRect();
    const x = clientX - r.left, y = clientY - r.top;
    // the lenses are tiny on screen: a few pixels around them count too
    const a = anchors();
    for (const k of ['lamp', 'lamp2']) if (Math.hypot(a[k].x - x, a[k].y - y) < 16) return 'lamp';
    placeCamera();
    ndc.set((x / r.width) * 2 - 1, -(y / r.height) * 2 + 1);
    ray.setFromCamera(ndc, camera);
    const hit = ray.intersectObjects(meshes, false)[0];
    if (!hit) return null;
    return parts[hit.object.material.name] || 'body';
  }

  // a little hop, like the car bounces on its springs
  const rest = car.position.y;
  let hopping = false;
  async function hop() {
    if (hopping || printing) return;
    hopping = true;
    await tween(reduced() ? 0 : 750, (k) => {
      const b = Math.abs(Math.sin(k * Math.PI * 2)) * (1 - k) * (k < 0.5 ? 1 : 0.45);
      car.position.y = rest + b * 0.014;
      car.rotation.x = -Math.sin(k * Math.PI * 2) * (1 - k) * 0.05;
    });
    car.position.y = rest;
    car.rotation.x = 0;
    hopping = false;
  }

  // front wheels spin round (they turn around their own axle, the car stays where it is)
  const wheels = ['wheel-front-L', 'wheel-front-R'].map((n) => car.getObjectByName(n)).filter(Boolean);
  let spinning = false;
  async function spin() {
    if (spinning || !wheels.length) return;
    spinning = true;
    await tween(reduced() ? 0 : 1100, (k) => {
      const turn = (1 - Math.pow(1 - k, 3)) * Math.PI * 4; // two turns, slowing down
      wheels.forEach((w) => (w.rotation.x = turn));
    });
    wheels.forEach((w) => (w.rotation.x = 0));
    spinning = false;
  }

  // flash the headlights twice, or the tail lights (brake), whatever the theme
  let flashing = false;
  async function flashLamps(which = 'head') {
    if (flashing) return;
    flashing = true;
    await tween(reduced() ? 0 : 900, (k) => {
      flash[which] = Math.sin(k * Math.PI * 4) > 0 ? 1 : 0;
    });
    flash[which] = 0;
    dirty = true;
    flashing = false;
  }

  return { print, fadeLights, setLights, anchors, pick, hop, spin, flashLamps };
}
