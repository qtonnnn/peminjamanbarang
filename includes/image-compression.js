"use strict";

window.compressImageData = async function (source, { maxDimension = 1280, maxBytes = 1400000 } = {}) {
  const width = source.videoWidth || source.naturalWidth || source.width;
  const height = source.videoHeight || source.naturalHeight || source.height;
  if (!width || !height) {
    throw new Error("Gambar tidak dapat dibaca.");
  }

  let scale = Math.min(1, maxDimension / Math.max(width, height));
  let canvas = document.createElement("canvas");
  let context;

  async function encode(quality) {
    return new Promise((resolve, reject) => {
      canvas.toBlob((blob) => {
        if (blob) {
          resolve(blob);
        } else {
          reject(new Error("Gambar gagal dikompres."));
        }
      }, "image/jpeg", quality);
    });
  }

  for (let attempt = 0; attempt < 8; attempt += 1) {
    canvas.width = Math.max(1, Math.round(width * scale));
    canvas.height = Math.max(1, Math.round(height * scale));
    context = canvas.getContext("2d");
    if (!context) {
      throw new Error("Browser tidak dapat memproses gambar.");
    }

    context.fillStyle = "#fff";
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.drawImage(source, 0, 0, canvas.width, canvas.height);

    const quality = Math.max(0.45, 0.82 - Math.floor(attempt / 2) * 0.1);
    const blob = await encode(quality);
    if (blob.size <= maxBytes) {
      return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(String(reader.result));
        reader.onerror = () => reject(new Error("Gambar hasil kompresi gagal dibaca."));
        reader.readAsDataURL(blob);
      });
    }

    if (attempt % 2 === 1) {
      scale *= 0.85;
    }
  }

  throw new Error("Gambar terlalu besar untuk dikompres. Pilih gambar lain.");
};
