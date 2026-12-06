<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\ProductCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home(ProductCatalog $catalog): View
    {
        return view('pages.home', [
            'featuredProducts' => $catalog->featured(6),
            'productCount' => $catalog->count(),
            'priceFrom' => $catalog->priceFrom(),
        ]);
    }

    public function products(ProductCatalog $catalog): View
    {
        return view('pages.products', [
            'products' => $catalog->all(),
            'categories' => $catalog->categories(),
            'priceFrom' => $catalog->priceFrom(),
        ]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('translations');

        return view('pages.product', [
            'product' => $product,
            'relatedProducts' => $product->related(4),
        ]);
    }

    public function useCases(): View
    {
        return view('pages.use-cases');
    }

    public function app(): View
    {
        return view('pages.app');
    }

    public function quote(): View
    {
        return view('pages.quote');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    /**
     * Generate a localized XML sitemap with hreflang alternates.
     */
    public function sitemap(): Response
    {
        $pages = [
            'home' => ['priority' => '1.0', 'changefreq' => 'weekly'],
            'products' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'use_cases' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            'app' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            'quote' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            'contact' => ['priority' => '0.7', 'changefreq' => 'yearly'],
        ];

        $locales = config('locales.supported', []);
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

        foreach ($pages as $page => $meta) {
            foreach (array_keys($locales) as $locale) {
                $xml .= '<url>';
                $xml .= '<loc>'.e(route($locale.'.'.$page)).'</loc>';

                foreach ($locales as $alternateLocale => $alternateMeta) {
                    $xml .= '<xhtml:link rel="alternate" hreflang="'.e($alternateMeta['hreflang']).'" href="'.e(route($alternateLocale.'.'.$page)).'"/>';
                }

                $xml .= '<changefreq>'.$meta['changefreq'].'</changefreq>';
                $xml .= '<priority>'.$meta['priority'].'</priority>';
                $xml .= '</url>';
            }
        }

        $products = Product::query()->active()->ordered()->get(['slug']);

        foreach ($products as $product) {
            foreach (array_keys($locales) as $locale) {
                $xml .= '<url>';
                $xml .= '<loc>'.e(route($locale.'.product', $product)).'</loc>';

                foreach ($locales as $alternateLocale => $alternateMeta) {
                    $xml .= '<xhtml:link rel="alternate" hreflang="'.e($alternateMeta['hreflang']).'" href="'.e(route($alternateLocale.'.product', $product)).'"/>';
                }

                $xml .= '<changefreq>monthly</changefreq>';
                $xml .= '<priority>0.7</priority>';
                $xml .= '</url>';
            }
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
