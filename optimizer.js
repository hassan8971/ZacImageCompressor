// optimizer.js
import sharp from 'sharp';

const input = process.argv[2];
const output = process.argv[3];
const options = JSON.parse(process.argv[4] || '{}');

const format = options.format || 'webp';
const quality = parseInt(options.quality, 10) || 75;
const effort = parseInt(options.effort, 10) || 4;
const lossless = options.lossless === true || options.lossless === 'true';

let sharpInstance = sharp(input, { animated: true }); // پشتیبانی از گیف/WebP انیمیشن

// ۱. بخش Edit: تغییر سایز (Resize)
if (options.resize && options.width) {
    sharpInstance = sharpInstance.resize({
        width: parseInt(options.width, 10),
        withoutEnlargement: true
    });
}

// ۲. بخش Compress: تنظیمات اختصاصی هر فرمت
let formatOptions = { quality: quality };

switch (format) {
    case 'webp':
        formatOptions = { 
            ...formatOptions, 
            effort: effort, // بازه 0 تا 6
            lossless: lossless,
            smartSubsample: true
        };
        break;
    case 'avif':
        formatOptions = { 
            ...formatOptions, 
            effort: effort > 9 ? 9 : effort, // AVIF تا 9 پشتیبانی می‌کند
            lossless: lossless 
        };
        break;
    case 'jpeg':
        formatOptions = { 
            ...formatOptions, 
            mozjpeg: true,
            trellisQuantisation: true,
            overshootDeringing: true,
            optimizeScans: true,
            // اگر کاربر داده‌های شفاف را می‌خواست، دقت رنگ را بالا می‌بریم
            chromaSubsampling: options.preserveTransparent ? '4:4:4' : '4:2:0'
        };
        break;
    case 'png':
        formatOptions = { 
            ...formatOptions, 
            compressionLevel: 9,
            effort: 10,
            // بخش Edit: کاهش پالت رنگ (فقط روی PNG بیشترین تاثیر را دارد)
            palette: options.reducePalette === true || options.reducePalette === 'true',
            colors: options.reducePalette ? 256 : undefined
        };
        break;
}

sharpInstance
    .withMetadata(false) // حذف EXIF سنگین
    .toFormat(format, formatOptions)
    .toFile(output)
    .then(info => {
        console.log(JSON.stringify({ success: true, info }));
    })
    .catch(err => {
        console.error(JSON.stringify({ success: false, error: err.message }));
        process.exit(1);
    });