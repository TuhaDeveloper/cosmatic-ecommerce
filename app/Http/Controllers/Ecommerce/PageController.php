<?php

namespace App\Http\Controllers\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductServiceCategory;
use App\Models\Vlog;
use App\Models\Banner;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    private function getSidebarCategories()
    {
        return Cache::remember('active_categories_with_children', 3600, function () {
            return ProductServiceCategory::where('status', 'active')
                ->where('show_in_ecommerce', 1)
                ->whereNull('parent_id')
                ->with([
                    'children' => function ($q) {
                        $q->where('status', 'active')
                            ->where('show_in_ecommerce', 1)
                            ->with([
                                'children' => function ($q2) {
                                    $q2->where('status', 'active')->where('show_in_ecommerce', 1);
                                }
                            ])
                            ->orderBy('name');
                    }
                ])
                ->orderBy('name')
                ->get();
        });
    }

    private function getMaxProductPrice()
    {
        return Cache::remember('max_product_price', 3600, function () {
            return Product::published()->max('price') ?? 0;
        });
    }

    private function attachWishlistStatus($products)
    {
        $userId = Auth::id();
        if (!$userId)
            return $products;

        $productIds = $products instanceof \Illuminate\Pagination\LengthAwarePaginator
            ? $products->pluck('id')->toArray()
            : $products->pluck('id')->toArray();

        $wishlistedIds = Wishlist::where('user_id', $userId)
            ->whereIn('product_id', $productIds)
            ->pluck('product_id')
            ->toArray();

        foreach ($products as $product) {
            $product->is_wishlisted = in_array($product->id, $wishlistedIds);
        }

        return $products;
    }

    public function index()
    {
        $categories = $this->getSidebarCategories();

        $homeData = Cache::remember('home_page_data', 600, function () {
            return [
                'featuredCategories' => ProductServiceCategory::where('status', 'active')
                    ->where('show_in_ecommerce', 1)
                    ->whereNull('parent_id')
                    ->get(),
                'bestDeals' => Product::published()
                    ->orderByRaw('CASE WHEN discount > 0 THEN 0 ELSE 1 END')
                    ->orderBy('discount', 'desc')
                    ->orderBy('id', 'desc')
                    ->take(8)
                    ->get(),
                'banners' => Banner::active()->where('position', 'hero')->orderBy('id', 'desc')->get(),
                'vlogs' => Vlog::where('is_active', 1)->orderBy('id', 'desc')->take(6)->get(),
                'vlogBottomBanners' => Banner::active()->where('position', 'vlogs_bottom')->orderBy('id', 'desc')->get(),
                'featureDeals' => Banner::active()->where('position', 'feature_deal')->orderBy('sort_order', 'asc')->orderBy('id', 'desc')->take(3)->get(),
            ];
        });

        $featuredCategories = $homeData['featuredCategories'];
        $bestDeals = $homeData['bestDeals'];
        $banners = $homeData['banners'];
        $vlogs = $homeData['vlogs'];
        $vlogBottomBanners = $homeData['vlogBottomBanners'];
        $featureDeals = $homeData['featureDeals'];

        $this->attachWishlistStatus($bestDeals);

        $pageTitle = 'Home';
        return view('ecommerce.home', compact('categories', 'featuredCategories', 'bestDeals', 'banners', 'vlogs', 'vlogBottomBanners', 'featureDeals', 'pageTitle'));
    }

    public function categories()
    {
        $categories = ProductServiceCategory::where('status', 'active')
            ->where('show_in_ecommerce', 1)
            ->whereNull('parent_id')
            ->with([
                'children' => function ($q) {
                    $q->where('status', 'active')->where('show_in_ecommerce', 1);
                }
            ])
            ->get();

        $pageTitle = 'All Categories';
        return view('ecommerce.categories', compact('categories', 'pageTitle'));
    }

    public function about()
    {
        $pageTitle = 'About Us';
        return view('ecommerce.about', compact('pageTitle'));
    }

    public function bestDeals(Request $request)
    {
        $isAjax = $request->ajax() || $request->get('infinite_scroll');

        $products = Product::published()
            ->with(['category', 'brand'])
            ->orderByRaw('CASE WHEN discount > 0 THEN 0 ELSE 1 END')
            ->orderBy('discount', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withPath('/best-deal')
            ->withQueryString();

        $this->attachWishlistStatus($products);

        // Return JSON for AJAX requests without loading sidebar data
        if ($isAjax) {
            $html = view('ecommerce.partials.best-deal-grid', [
                'products' => $products,
                'hidePagination' => false,
            ])->render();

            return response()->json([
                'success' => true,
                'html' => $html,
                'hasMore' => $products->hasMorePages(),
                'currentPage' => $products->currentPage(),
                'total' => $products->total(),
                'count' => $products->count(),
            ]);
        }

        $categories = $this->getSidebarCategories();
        $maxProductPrice = $this->getMaxProductPrice();
        $priceMin = $request->get('price_min', 0);
        $priceMax = $request->get('price_max', $maxProductPrice);
        $selectedCategories = $request->get('categories', []);
        $selectedRatings = $request->get('rating', []);
        $selectedSort = $request->get('sort', '');

        $pageTitle = 'Best Deals';
        return view('ecommerce.best-deal', compact('products', 'categories', 'pageTitle', 'priceMin', 'priceMax', 'maxProductPrice', 'selectedCategories', 'selectedRatings', 'selectedSort'));
    }

    public function featured(Request $request)
    {
        $categories = $this->getSidebarCategories();
        $products = Product::published()
            ->where('is_featured', 1)
            ->paginate(20);
        $this->attachWishlistStatus($products);

        $maxProductPrice = $this->getMaxProductPrice();
        $priceMin = $request->get('price_min', 0);
        $priceMax = $request->get('price_max', $maxProductPrice);
        $selectedCategories = $request->get('categories', []);
        $selectedRatings = $request->get('rating', []);
        $selectedSort = $request->get('sort', '');

        $pageTitle = 'Featured Products';
        return view('ecommerce.featured', compact('products', 'categories', 'pageTitle', 'priceMin', 'priceMax', 'maxProductPrice', 'selectedCategories', 'selectedRatings', 'selectedSort'));
    }

    public function contact()
    {
        $pageTitle = 'Contact Us';
        return view('ecommerce.contact', compact('pageTitle'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Thank you! Your message has been received. Our concierge team will contact you shortly.']);
        }

        return back()->with('success', 'Thank you! Your message has been received. Our concierge team will contact you shortly.');
    }

    public function privacy()
    {
        $page = \App\Models\AdditionalPage::where('slug', 'privacy-policy')->firstOrFail();
        $pageTitle = $page->title;
        return view('ecommerce.additionalPage', compact('page', 'pageTitle'));
    }

    public function terms()
    {
        $page = \App\Models\AdditionalPage::where('slug', 'terms-conditions')->firstOrFail();
        $pageTitle = $page->title;
        return view('ecommerce.additionalPage', compact('page', 'pageTitle'));
    }

    public function shipping()
    {
        $pageTitle = 'Shipping Policy';
        return view('ecommerce.shipping', compact('pageTitle'));
    }

    public function faqs()
    {
        $pageTitle = 'Frequently Asked Questions';
        return view('ecommerce.faqs', compact('pageTitle'));
    }

    public function vlogs(Request $request)
    {
        $vlogs = Vlog::where('is_active', 1)->orderBy('id', 'desc')->paginate(12);
        $pageTitle = 'Collections';
        $sort = $request->get('sort', 'latest');
        return view('ecommerce.vlogs', compact('vlogs', 'pageTitle', 'sort'));
    }

    public function additionalPage($slug)
    {
        $page = \App\Models\AdditionalPage::where('slug', $slug)->firstOrFail();
        $pageTitle = $page->title;
        return view('ecommerce.additionalPage', compact('page', 'pageTitle'));
    }

    public function categoryWiseProducts(Request $request)
    {
        $request->merge(['category' => $request->slug]);
        return $this->products($request);
    }

    public function productDetails($slug)
    {
        $product = Cache::remember("product_details_{$slug}", 1800, function () use ($slug) {
            return Product::published()
                ->with([
                    'category',
                    'brand',
                    'galleries',
                    'branchStock',
                    'warehouseStock',
                    'variations.stocks.warehouse',
                    'variations.combinations.attribute',
                    'variations.combinations.attributeValue',
                    'approvedReviews.user'
                ])
                ->where('slug', $slug)
                ->firstOrFail();
        });

        $userId = Auth::id();
        $product->is_wishlisted = $userId ? Wishlist::where('user_id', $userId)->where('product_id', $product->id)->exists() : false;

        // Extract and organize variation attribute groups for lightning-fast UI rendering
        $attributeGroups = [];
        $variationsJson = [];

        if ($product->has_variations) {
            foreach ($product->variations as $variation) {
                if ($variation->status !== 'active')
                    continue;

                $comboMap = [];
                foreach ($variation->combinations as $combination) {
                    $attr = $combination->attribute;
                    $val = $combination->attributeValue;
                    if (!$attr || !$val)
                        continue;

                    $comboMap[$attr->id] = $val->id;

                    if (!isset($attributeGroups[$attr->id])) {
                        $attributeGroups[$attr->id] = [
                            'id' => $attr->id,
                            'name' => $attr->name,
                            'values' => []
                        ];
                    }
                    if (!isset($attributeGroups[$attr->id]['values'][$val->id])) {
                        $attributeGroups[$attr->id]['values'][$val->id] = [
                            'id' => $val->id,
                            'label' => $val->value,
                            'color_code' => $val->color_code,
                            'image' => $val->image ? asset($val->image) : null,
                        ];
                    }
                }

                $vPrice = (float) $variation->price;
                $vDiscount = $variation->discount > 0 ? (float) $variation->discount : 0;
                $vEffective = $vDiscount > 0 && $vDiscount < $vPrice ? $vDiscount : $vPrice;
                $stock = $variation->stocks->sum('quantity');

                $variationsJson[] = [
                    'id' => $variation->id,
                    'name' => $variation->name,
                    'sku' => $variation->sku,
                    'price' => $vPrice,
                    'discount' => $vDiscount,
                    'effective_price' => $vEffective,
                    'in_stock' => $stock > 0,
                    'stock' => $stock,
                    'image' => $variation->image ? asset($variation->image) : null,
                    'attribute_combinations' => $comboMap,
                ];
            }
        }

        $relatedProducts = Cache::remember("related_products_{$product->id}_{$product->category_id}", 1800, function () use ($product) {
            return Product::published()
                ->with(['category', 'brand'])
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->take(8)
                ->get();
        });
        $this->attachWishlistStatus($relatedProducts);

        $pageTitle = $product->name;
        return view('ecommerce.productDetails', compact('product', 'relatedProducts', 'pageTitle', 'attributeGroups', 'variationsJson'));
    }

    public function comboDetails($slug)
    {
        $combo = Product::where('type', 'combo')
            ->where('slug', $slug)
            ->where('status', 'active')
            ->with(['comboItems.product', 'comboItems.variation'])
            ->firstOrFail();

        $userId = Auth::id();
        $combo->is_wishlisted = $userId ? Wishlist::where('user_id', $userId)->where('product_id', $combo->id)->exists() : false;

        // Check if combo items are in stock
        $combo->in_stock = true;
        foreach ($combo->comboItems as $item) {
            // Add stock check logic here based on your stock system
            // if ($item->product->stock < $item->quantity) $combo->in_stock = false;
        }

        $pageTitle = $combo->name . ' - Combo Offer';
        return view('ecommerce.combo-details', compact('combo', 'pageTitle'));
    }

    public function filterProducts(Request $request)
    {
        return $this->products($request);
    }

    public function products(Request $request)
    {
        $isAjax = $request->ajax();
        $query = Product::published()->with(['category', 'brand']);

        // Get current filter values
        $maxProductPrice = $this->getMaxProductPrice();
        $priceMin = $request->get('price_min', 0);
        $priceMax = $request->get('price_max', $maxProductPrice);
        $selectedCategories = $request->get('categories', []);
        $selectedBrands = $request->get('brands', []);
        $selectedInStock = $request->boolean('in_stock');
        $selectedRatings = $request->get('rating', []);
        $selectedSort = $request->get('sort', 'newest');

        // Category filter - include child categories
        if ($request->has('categories') && is_array($request->categories) && count($request->categories)) {
            $categoryIds = ProductServiceCategory::whereIn('slug', $request->categories)->pluck('id')->toArray();
            $allCategoryIds = ProductServiceCategory::getAllChildIdsForCategories($categoryIds);
            $query->whereIn('category_id', $allCategoryIds);
        } elseif ($request->has('category') && $request->category) {
            $categorySlug = $request->category;
            $selectedCategories = [$categorySlug];
            $categorySub = ProductServiceCategory::where('slug', $categorySlug)->first();
            if ($categorySub) {
                $allCategoryIds = ProductServiceCategory::getAllChildIdsForCategories([$categorySub->id]);
                if (!empty($allCategoryIds)) {
                    $query->whereIn('category_id', $allCategoryIds);
                }
            }
        }

        // Brand filter
        if ($request->has('brands') && is_array($request->brands) && count($request->brands)) {
            $query->whereIn('brand_id', $request->brands);
        }

        // In Stock filter
        if ($request->filled('in_stock') && $request->in_stock == '1') {
            $query->where(function ($q) {
                $q->where('manage_stock', false)
                    ->orWhereHas('branchStock', function ($bs) {
                        $bs->where('quantity', '>', 0);
                    })
                    ->orWhereHas('warehouseStock', function ($ws) {
                        $ws->where('quantity', '>', 0);
                    })
                    ->orWhereHas('variations.stocks', function ($vs) {
                        $vs->where('quantity', '>', 0);
                    });
            });
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        switch ($selectedSort) {
            case 'newest':
                $query->orderBy('id', 'desc');
                break;
            case 'price_low':
            case 'lowToHigh':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
            case 'highToLow':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('id', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $products = $query->paginate(12)->withPath('/products')->withQueryString();
        $this->attachWishlistStatus($products);

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'html' => view('ecommerce.partials.product-grid', ['products' => $products, 'hidePagination' => false])->render(),
                'total' => $products->total(),
                'count' => $products->count(),
                'hasMore' => $products->hasMorePages(),
                'currentPage' => $products->currentPage(),
                'lastPage' => $products->lastPage(),
                'max_price' => $maxProductPrice
            ]);
        }

        $categories = $this->getSidebarCategories();
        $brands = Cache::remember('active_brands_with_counts', 3600, function () {
            return \App\Models\Brand::withCount([
                'products' => function ($q) {
                    $q->published();
                }
            ])->having('products_count', '>', 0)->get();
        });

        $pageTitle = 'Products';
        return view('ecommerce.products', compact('products', 'categories', 'brands', 'priceMin', 'priceMax', 'maxProductPrice', 'selectedCategories', 'selectedBrands', 'selectedInStock', 'selectedRatings', 'selectedSort', 'pageTitle'));
    }

    public function search(Request $request)
    {
        $q = trim($request->query('search') ?? $request->query('q') ?? $request->query('query') ?? '');
        $categories = $this->getSidebarCategories();
        $brands = Cache::remember('active_brands_with_counts', 3600, function () {
            return \App\Models\Brand::withCount([
                'products' => function ($q) {
                    $q->published();
                }
            ])->having('products_count', '>', 0)->get();
        });
        $query = Product::published()->with(['category', 'brand']);

        if (!empty($q)) {
            $query->where(function($b) use ($q) {
                $b->where('name', 'LIKE', "%{$q}%")
                  ->orWhere('sku', 'LIKE', "%{$q}%")
                  ->orWhere('short_desc', 'LIKE', "%{$q}%")
                  ->orWhere('description', 'LIKE', "%{$q}%")
                  ->orWhereHas('category', function($cq) use ($q) {
                      $cq->where('name', 'LIKE', "%{$q}%");
                  })
                  ->orWhereHas('brand', function($bq) use ($q) {
                      $bq->where('name', 'LIKE', "%{$q}%");
                  });
            });
        }

        $maxProductPrice = $this->getMaxProductPrice();
        $products = $query->paginate(20)->appends($request->query());
        $this->attachWishlistStatus($products);

        $pageTitle = !empty($q) ? 'Search Results for "' . $q . '"' : 'Search Products';

        $priceMin = $request->get('price_min', 0);
        $priceMax = $request->get('price_max', $maxProductPrice);
        $selectedCategories = [];
        $selectedBrands = [];
        $selectedInStock = null;
        $selectedRatings = [];
        $selectedSort = '';

        return view('ecommerce.products', compact('products', 'categories', 'brands', 'pageTitle', 'priceMin', 'priceMax', 'maxProductPrice', 'selectedCategories', 'selectedBrands', 'selectedInStock', 'selectedRatings', 'selectedSort'));
    }

    public function searchSuggestions(Request $request)
    {
        $search = $request->get('q');
        $products = Product::published()
            ->where('name', 'LIKE', "%{$search}%")
            ->take(8)
            ->get();

        $results = [];
        foreach ($products as $product) {
            $results[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => asset($product->image),
                'url' => route('product.details', $product->slug)
            ];
        }

        return response()->json($results);
    }
}
