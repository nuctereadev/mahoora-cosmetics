<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $slides = HeroSlide::active()->get();
        view()->share('heroSlides', $slides->map(fn ($s) => [
            'title' => $s->title,
            'text' => $s->text,
            'price' => $s->price_from,
        ])->all());

        return view('home', [
            'slides' => $slides,
            'categories' => Category::active()->get(),
            'best' => Product::active()->where('is_best', true)->take(5)->get(),
            'discount' => Product::active()->where('is_discount', true)->take(4)->get(),
            'fresh' => Product::active()->where('is_new', true)->take(5)->get(),
            'brands' => Brand::active()->get(),
            'articles' => Article::active()->get(),
            'featured' => Article::active()->where('is_featured', true)->first() ?? Article::active()->first(),
        ]);
    }

    public function category(Request $request, Category $category)
    {
        $products = $this->sorted(Product::active()->where('category_id', $category->id), $request)->get();

        return view('pages.listing', [
            'title' => $category->name,
            'subtitle' => $category->subtitle,
            'products' => $products,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'دسته‌بندی‌ها', 'url' => route('home').'#categories'], ['label' => $category->name]],
        ]);
    }

    public function brand(Request $request, Brand $brand)
    {
        $products = $this->sorted(Product::active()->where('brand_id', $brand->id), $request)->get();

        return view('pages.listing', [
            'title' => 'محصولات برند '.$brand->name,
            'subtitle' => $brand->subtitle,
            'products' => $products,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'برندها', 'url' => route('home').'#brands'], ['label' => $brand->name]],
        ]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q'));

        $products = Product::active()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', '%'.$query.'%')
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', '%'.$query.'%'))
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', '%'.$query.'%'));
                });
            });

        $products = $this->sorted($products, $request)->get();

        return view('pages.listing', [
            'title' => $query === '' ? 'همه‌ی محصولات' : 'جست‌وجو برای «'.$query.'»',
            'subtitle' => $products->count().' محصول پیدا شد',
            'products' => $products,
            'query' => $query,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'جست‌وجو']],
        ]);
    }

    private function sorted($query, Request $request)
    {
        return match ((string) $request->query('sort')) {
            'cheap' => $query->orderBy('price'),
            'expensive' => $query->orderByDesc('price'),
            'new' => $query->orderByDesc('id'),
            'popular' => $query->orderByDesc('reviews'),
            default => $query,
        };
    }

    public function product(Product $product)
    {
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where(fn ($q) => $q->where('category_id', $product->category_id)->orWhere('brand_id', $product->brand_id))
            ->take(5)
            ->get();

        return view('pages.product', [
            'product' => $product,
            'related' => $related,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => $product->category?->name ?? 'محصولات', 'url' => $product->category ? route('category', $product->category) : route('home')], ['label' => $product->name]],
        ]);
    }
}
