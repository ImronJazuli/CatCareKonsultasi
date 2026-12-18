<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Services\AdminWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'products',
            ]),
        ]);
    }

    public function create(Request $request, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'products',
                'initialProductModal' => 'create',
            ]),
        ]);
    }

    public function store(StoreProductRequest $request, AdminWorkspaceService $workspace): JsonResponse|RedirectResponse
    {
        $product = Product::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Produk \"{$product->name}\" berhasil ditambahkan.",
                'product' => $workspace->formatProduct($product),
                'dashboard' => $workspace->buildPayload($request->user(), [
                    'initialTab' => 'products',
                ]),
            ], 201);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'products',
                'initialEditProductId' => $product->id,
            ]),
        ]);
    }

    public function update(
        UpdateProductRequest $request,
        Product $product,
        AdminWorkspaceService $workspace,
    ): JsonResponse|RedirectResponse {
        $product->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Data produk \"{$product->name}\" berhasil diperbarui.",
                'product' => $workspace->formatProduct($product),
                'dashboard' => $workspace->buildPayload($request->user(), [
                    'initialTab' => 'products',
                ]),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(
        Request $request,
        Product $product,
        AdminWorkspaceService $workspace,
    ): JsonResponse|RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $name = $product->name;
        $product->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Produk \"{$name}\" berhasil dihapus.",
                'dashboard' => $workspace->buildPayload($request->user(), [
                    'initialTab' => 'products',
                ]),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }
}
