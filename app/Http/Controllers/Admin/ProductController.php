<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\AdminWorkspaceService;
use App\Services\StockMovementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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

    public function store(
        StoreProductRequest $request,
        AdminWorkspaceService $workspace,
        StockMovementService $stockService,
    ): JsonResponse|RedirectResponse {
        $product = Product::create($request->validated());

        if ((int) $product->stock > 0) {
            $stockService->logDirectChange(
                $product,
                $request->user(),
                0,
                (int) $product->stock,
                'admin_create',
                $product->id,
                'Stok awal saat tambah produk',
            );
        }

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
        StockMovementService $stockService,
    ): JsonResponse|RedirectResponse {
        $stockBefore = (int) $product->stock;
        $product->update($request->validated());
        $stockAfter = (int) $product->fresh()->stock;

        if ($stockBefore !== $stockAfter) {
            $stockService->logDirectChange(
                $product,
                $request->user(),
                $stockBefore,
                $stockAfter,
                'admin_edit',
                $product->id,
                'Pembaruan jumlah stok melalui edit produk',
            );
        }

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

    public function adjustStock(
        Request $request,
        Product $product,
        StockMovementService $stockService,
        AdminWorkspaceService $workspace,
    ): JsonResponse|RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(StockMovement::TYPES)],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $movement = $stockService->adjustStock(
            $product,
            $request->user(),
            $validated['type'],
            (int) $validated['quantity'],
            $validated['notes'] ?? null,
        );

        $freshProduct = $product->fresh();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Stok \"{$freshProduct->name}\" diperbarui ({$movement->stock_before} -> {$movement->stock_after}).",
                'product' => $workspace->formatProduct($freshProduct),
                'movement' => $movement->load(['product', 'user'])->toWorkspaceArray(),
                'dashboard' => $workspace->buildPayload($request->user(), [
                    'initialTab' => 'products',
                ]),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Stok \"{$freshProduct->name}\" berhasil disesuaikan.");
    }
}
