const path = require('path');
const sharp = require('sharp');

const SRC = path.join(__dirname, '..', 'images', 'watercolor-tropical-leaves-background_52683-64400.avif');
const OUT_LIGHT = path.join(__dirname, '..', 'images', 'leaf-bg-light.avif');
const OUT_DARK = path.join(__dirname, '..', 'images', 'leaf-bg-dark.avif');

(async () => {
  // Light: grayscale + brightness 0.8
  await sharp(SRC)
    .grayscale()
    .modulate({ brightness: 0.8 })
    .avif({ quality: 55 })
    .toFile(OUT_LIGHT);

  // Dark: grayscale + invert + brightness 1.2
  await sharp(SRC)
    .grayscale()
    .negate({ alpha: false })
    .modulate({ brightness: 1.2 })
    .avif({ quality: 55 })
    .toFile(OUT_DARK);

  console.log('Baked', OUT_LIGHT, OUT_DARK);
})();
