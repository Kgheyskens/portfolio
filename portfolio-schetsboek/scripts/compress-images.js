const fs = require('fs');
const path = require('path');
const sharp = require('sharp');

const ROOT = path.join(__dirname, '..', 'images');
const MAX_WIDTH = 1920;
const JPEG_QUALITY = 82;
const PNG_QUALITY = 85;
const MIN_BYTES_TO_PROCESS = 150 * 1024; // skip files already small (<150KB)

function walk(dir, acc = []) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) walk(full, acc);
    else acc.push(full);
  }
  return acc;
}

async function processFile(file) {
  const ext = path.extname(file).toLowerCase();
  if (!['.jpg', '.jpeg', '.png'].includes(ext)) return null;

  const originalSize = fs.statSync(file).size;
  if (originalSize < MIN_BYTES_TO_PROCESS) return { file, skipped: true, originalSize };

  const tmp = file + '.tmp';
  try {
    const img = sharp(file, { failOn: 'none' }).rotate();
    const meta = await img.metadata();
    let pipeline = img;
    if (meta.width && meta.width > MAX_WIDTH) {
      pipeline = pipeline.resize({ width: MAX_WIDTH, withoutEnlargement: true });
    }
    if (ext === '.png') {
      pipeline = pipeline.png({ quality: PNG_QUALITY, compressionLevel: 9 });
    } else {
      pipeline = pipeline.jpeg({ quality: JPEG_QUALITY, mozjpeg: true });
    }
    await pipeline.toFile(tmp);
    const newSize = fs.statSync(tmp).size;
    if (newSize < originalSize) {
      fs.renameSync(tmp, file);
      return { file, originalSize, newSize, saved: originalSize - newSize };
    } else {
      fs.unlinkSync(tmp);
      return { file, originalSize, newSize: originalSize, saved: 0, kept: true };
    }
  } catch (err) {
    if (fs.existsSync(tmp)) fs.unlinkSync(tmp);
    return { file, error: err.message };
  }
}

(async () => {
  const files = walk(ROOT);
  let totalOrig = 0, totalNew = 0, processed = 0, skipped = 0, errors = 0;
  for (const f of files) {
    const r = await processFile(f);
    if (!r) continue;
    const rel = path.relative(ROOT, r.file);
    if (r.error) { errors++; console.log(`ERR  ${rel}: ${r.error}`); continue; }
    if (r.skipped) { skipped++; totalOrig += r.originalSize; totalNew += r.originalSize; continue; }
    processed++;
    totalOrig += r.originalSize;
    totalNew += r.newSize;
    const kb = (n) => (n / 1024).toFixed(0);
    const pct = r.originalSize ? Math.round((1 - r.newSize / r.originalSize) * 100) : 0;
    console.log(`${r.kept ? 'KEEP' : 'OK  '} ${rel}: ${kb(r.originalSize)}KB -> ${kb(r.newSize)}KB (${pct}%)`);
  }
  const mb = (n) => (n / 1024 / 1024).toFixed(2);
  console.log(`\nprocessed=${processed} skipped=${skipped} errors=${errors}`);
  console.log(`total: ${mb(totalOrig)}MB -> ${mb(totalNew)}MB (saved ${mb(totalOrig - totalNew)}MB)`);
})();
