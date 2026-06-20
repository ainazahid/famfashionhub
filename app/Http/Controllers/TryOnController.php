<?php

namespace App\Http\Controllers;

use App\Services\TryOnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Throwable;

class TryOnController extends Controller
{
    public function __construct(private readonly TryOnService $tryOn)
    {
    }

    public function show(int $product): View
    {
        $model    = \App\Models\Product::findOrFail($product);
        $name     = $model->name;
        $image    = asset($model->first_image);
        $category = optional($model->category)->name;

        return view('tryon.index', [
            'productId'       => $product,
            'productName'     => $name,
            'productImageUrl' => $image,
            'productCategory' => $category,
        ]);
    }

    public function generate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_image'         => 'nullable|image|max:8192',
            'user_image_base64'  => 'nullable|string',
            'product_image_url'  => ['required', 'string', 'regex:/^https?:\/\/.+/i'],
            'product_name'       => 'required|string|max:255',
            'product_category'   => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error'   => $validator->errors()->first(),
            ], 422);
        }

        if (!$request->hasFile('user_image') && !$request->filled('user_image_base64')) {
            return response()->json([
                'success' => false,
                'error'   => 'Please upload a photo or take one with your camera.',
            ], 422);
        }

        try {
            if ($request->hasFile('user_image')) {
                $file = $request->file('user_image');
                $userImage = base64_encode(file_get_contents($file->getRealPath()));
                $userMime  = $file->getMimeType() ?: 'image/jpeg';
            } else {
                [$userImage, $userMime] = $this->parseDataUrl($request->input('user_image_base64'));
            }

            $product = $this->resolveProductImage($request->input('product_image_url'));

            $result = $this->tryOn->generate(
                $userImage,
                $userMime,
                $product['data'],
                $product['mime'],
                $request->input('product_name'),
                $request->input('product_category')
            );

            return response()->json([
                'success' => true,
                'image'   => 'data:' . $result['mime'] . ';base64,' . $result['image'],
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    private function parseDataUrl(string $dataUrl): array
    {
        if (!preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/', $dataUrl, $matches)) {
            throw new \InvalidArgumentException('Invalid camera image data.');
        }

        return [$matches[2], $matches[1]];
    }

    private function resolveProductImage(string $url): array
    {
        $host = parse_url($url, PHP_URL_HOST);
        $path = parse_url($url, PHP_URL_PATH);

        $localHosts = [
            'localhost',
            '127.0.0.1',
            parse_url(config('app.url'), PHP_URL_HOST),
            request()->getHost(),
        ];

        if ($host && in_array($host, array_filter($localHosts), true) && $path) {
            $localPath = public_path(urldecode(ltrim($path, '/')));

            if (is_file($localPath)) {
                return [
                    'data' => base64_encode(file_get_contents($localPath)),
                    'mime' => mime_content_type($localPath) ?: 'image/jpeg',
                ];
            }
        }

        return $this->tryOn->fetchRemoteImage($url);
    }
}
