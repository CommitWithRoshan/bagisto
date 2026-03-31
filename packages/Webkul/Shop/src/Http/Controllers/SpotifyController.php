<?php

namespace Webkul\Shop\Http\Controllers;

use Illuminate\View\View;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Shop\Http\Resources\ProductResource;

class SpotifyController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected CategoryRepository $categoryRepository
    ) {}

    /**
     * Loads the Spotify-like interface for the storefront.
     *
     * @return View
     */
    public function index()
    {
        $products = $this->productRepository->getAll();

        $recentProducts = ProductResource::collection($products->take(6));
        $recommendedProducts = ProductResource::collection($products->slice(6, 10));
        $topCategories = $this->categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);

        return view('shop::spotify.index', compact('recentProducts', 'recommendedProducts', 'topCategories'));
    }
}
