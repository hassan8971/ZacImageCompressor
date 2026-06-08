<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class ImageController extends Controller
{
    public function process(Request $request)
    {
        // اعتبارسنجی تمام پارامترهای جدید پنل تنظیمات
        $request->validate([
            'image' => 'required|image|max:15360',
            'format' => 'required|in:webp,jpeg,png,avif',
            'quality' => 'required|integer|min:1|max:100',
            'effort' => 'nullable|integer|min:0|max:10',
            'lossless' => 'nullable|string', // Checkbox value is usually string "true"/"false"
            'resize' => 'nullable|string',
            'width' => 'nullable|integer|min:10|max:5000',
            'reducePalette' => 'nullable|string',
            'preserveTransparent' => 'nullable|string',
        ]);

        $file = $request->file('image');
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $format = $request->format;

        $inputPath = $file->storeAs('temp', 'input_' . time() . '.' . $file->extension());
        $fullInputPath = Storage::path($inputPath);

        $savedFileName = time() . '_' . $originalName . '_optimized.' . $format;
        $outputPath = 'optimized/' . $savedFileName;

        if (!Storage::disk('public')->exists('optimized')) {
            Storage::disk('public')->makeDirectory('optimized');
        }
        $fullOutputPath = Storage::disk('public')->path($outputPath);

        // پکیج کردن تمام تنظیمات در یک JSON برای ارسال به Node.js
        $options = json_encode([
            'format' => $format,
            'quality' => $request->quality,
            'effort' => $request->effort ?? 4,
            'lossless' => filter_var($request->lossless, FILTER_VALIDATE_BOOLEAN),
            'resize' => filter_var($request->resize, FILTER_VALIDATE_BOOLEAN),
            'width' => $request->width,
            'reducePalette' => filter_var($request->reducePalette, FILTER_VALIDATE_BOOLEAN),
            'preserveTransparent' => filter_var($request->preserveTransparent, FILTER_VALIDATE_BOOLEAN),
        ]);

        // ارسال ۳ پارامتر: ورودی، خروجی، آپشن‌ها
        $process = new Process(['node', base_path('optimizer.js'), $fullInputPath, $fullOutputPath, $options]);
        $process->run();

        if (!$process->isSuccessful()) {
            Storage::delete($inputPath);
            return response()->json([
                'error' => 'خطا در پردازش تصویر توسط Sharp.',
                'details' => $process->getErrorOutput() ?: $process->getOutput()
            ], 500);
        }

        $originalSize = filesize($fullInputPath);
        $newSize = filesize($fullOutputPath);
        Storage::delete($inputPath);

        return response()->json([
            'url' => route('download.image', ['filename' => $savedFileName]),
            'filename' => $savedFileName,
            'original_size' => round($originalSize / 1024, 1),
            'new_size' => round($newSize / 1024, 1),
            'saving_percent' => round((($originalSize - $newSize) / $originalSize) * 100)
        ]);
    }

    public function download($filename)
    {
        $path = Storage::disk('public')->path('optimized/' . $filename);
        if (file_exists($path)) {
            return response()->download($path);
        }
        abort(404, 'فایل در سرور پیدا نشد!');
    }
}