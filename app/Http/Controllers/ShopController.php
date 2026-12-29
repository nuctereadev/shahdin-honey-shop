<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        return view('home', [
            'categories' => Category::active()->withCount(['products' => fn ($q) => $q->where('is_active', true)])->get(),
            'deals' => Product::active()->where('is_deal', true)->get(),
            'features' => Feature::active()->get(),
        ]);
    }

    public function shop(Request $request)
    {
        return $this->listing(Product::active(), $request, 'فروشگاه عسل شهدین', 'همهٔ عسل‌های طبیعی شهدین، از کندو تا سفره', true);
    }

    public function category(Request $request, Category $category)
    {
        return $this->listing(
            Product::active()->where('category_id', $category->id),
            $request,
            $category->name,
            null,
            false,
            [['label' => 'خانه', 'url' => route('home')], ['label' => 'محصولات', 'url' => route('home').'#cats'], ['label' => $category->name]],
        );
    }

    public function product(Product $product)
    {
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->take(4)
            ->get();

        return view('pages.product', [
            'product' => $product->load('category'),
            'related' => $related,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => $product->category?->name ?? 'فروشگاه', 'url' => $product->category ? route('category', $product->category) : route('search')], ['label' => $product->name]],
        ]);
    }

    public function blog()
    {
        return view('pages.magazine', [
            'articles' => Article::active()->get(),
            'title' => setting('blog_title', 'مجلهٔ عسل شهدین'),
            'subtitle' => setting('blog_sub'),
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'وبلاگ']],
        ]);
    }

    public function article(Article $article)
    {
        return view('pages.article', [
            'article' => $article,
            'more' => Article::active()->where('id', '!=', $article->id)->take(3)->get(),
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'وبلاگ', 'url' => route('magazine')], ['label' => $article->title]],
        ]);
    }

    private function listing($query, Request $request, string $title, ?string $subtitle = null, bool $withSearch = false, ?array $crumbs = null)
    {
        $q = $withSearch ? trim((string) $request->query('q')) : '';

        $products = $query
            ->when($q !== '', function ($builder) use ($q) {
                $builder->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', '%'.$q.'%')
                        ->orWhere('meta', 'like', '%'.$q.'%')
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', '%'.$q.'%'));
                });
            });

        $products = (match ((string) $request->query('sort')) {
            'cheap' => $products->orderBy('price'),
            'expensive' => $products->orderByDesc('price'),
            'new' => $products->orderByDesc('id'),
            'discount' => $products->orderByDesc('old_price'),
            default => $products,
        })->get();

        if ($q !== '') {
            $title = 'جست‌وجو برای «'.$q.'»';
            $subtitle = fa_num($products->count()).' کالا پیدا شد';
        }

        return view('pages.listing', [
            'title' => $title,
            'subtitle' => $subtitle,
            'products' => $products,
            'query' => $q,
            'crumbs' => $crumbs ?? [['label' => 'خانه', 'url' => route('home')], ['label' => 'فروشگاه']],
        ]);
    }
}
