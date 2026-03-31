<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{


    // homepage

    public function index()
    {


        $vegeAndFruit = Product::with('category')
            ->whereHas('category', function ($q) {
                $q->whereIn('slug', ['vegetables', 'fruits']);
            })
            ->where('is_active', true)
            ->take(8)
            ->get();

        $newProducts = Product::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();


        $featured_products = Product::where('is_active', true)->take(8)->get();

        return view('frontend.pages.index', compact('featured_products', 'vegeAndFruit', 'newProducts'));
    }






    //  about

    public function about()
    {
        return view('frontend.pages.about_us');
    }

    //   bill

    public function bill()
    {
        return view('frontend.pages.bill');
    }

    // career 

    public function career()
    {
        return view('frontend.pages.career');
    }

    // checkout

    public function checkout()
    {
        return view('frontend.pages.checkout');
    }


    // contact

    public function contact()
    {
        return view('frontend.pages.contact');
    }


    //  more liked products

    // More liked products
    public function more_liked_products()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('slug', 'more-like-this');
            })
            ->latest()
            ->take(3)
            ->get();

        return response()->json([
            'status' => true,
            'products' => $products,
        ]);
    }



    //  featured products

    public function featured_products_api()
    {

        $products = Product::with('category')->where('is_active', true)->whereHas('category', function ($query) {
            $query->where('slug', 'top-featured');
        })->latest()->take(8)->get();

        return response()->json([
            'status' => true,
            'products' => $products,
        ]);
    }


    // faqs or help

    public function faq()
    {
        return view('frontend.pages.faq');
    }

    // featured products

    public function featured_products()
    {
        return view('frontend.pages.featured_products');
    }

    // job details

    public function jobs()
    {
        return view('frontend.pages.job_details');
    }

    // new products

    public function new_products()
    {
        return view('frontend.pages.new_products');
    }

    // offers

    public function offers()
    {


        $offers = Offer::where('is_active', true)->get();

        return view('frontend.pages.offers', compact('offers'));
    }


    // order_placed

    public function order_placed()
    {
        return view('frontend.pages.featured_products');
    }

    // press 
    public function press()
    {
        return view('frontend.pages.press');
    }


    // privacy policy

    public function privacy_policy()
    {
        return view('frontend.pages.privacy_policy');
    }

    // refund & return policy

    public function refund_and_return_policy()
    {
        return view('frontend.pages.return_and_return_policy');
    }

    // request products


    public function request_product()
    {


        return view('frontend.pages.request_product');
    }

    // shop grid 

    public function shop(Request $request)
    {
        $products = null;


        if ($request->has('query') && !empty($request->query)) {

            $search = $request->query;

            $products = Product::with('category')
                ->where('is_active', true)
                ->where('name', 'LIKE', '%' . $search . '%')
                ->get();
        } else {

            $products = Product::with('category')->where('is_active', true)->get();
        }



        return view('frontend.pages.shop_grid', compact('products'));
    }




    public function all_products(Request $request)
    {
        $search   = $request->input('search');
        $category = $request->input('category');
        $sort     = $request->input('sort');
        $range    = $request->input('filterPriceRange');
        $savingRange    = $request->input('filterPriceSaving');




        // 🔹 Extract min/max range
        if ($range) {
            $count1 = strlen($range);
            $half = $count1 / 2;


            $min1 = substr($range, 0, $half);
            $max1 = substr($range, $half, $count1);

            $min1 = (float)$min1;
            $max1 = (float)$max1;
        } else {
            $min1 = null;
            $max1 = null;
        }


        if ($savingRange) {
            $count2 = strlen($savingRange);
            $half = $count2 / 2;


            $min2 = substr($savingRange, 0, $half);
            $max2 = substr($savingRange, $half, $count2);

            $min2 = (float)$min2;
            $max2 = (float)$max2;
        } else {
            $min2 = null;
            $max2 = null;
        }





        $products = Product::with('category')
            ->where('is_active', true)
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'LIKE', "{$search}%");
            })
            ->when($category, function ($q) use ($category) {
                $q->where('category_id', $category);
            })
            // 🔹 Price Range Filter (6 - 10)
            ->when(!is_null($min1) && !is_null($max1), function ($q) use ($min1, $max1) {
                $q->whereBetween('discount_price', [$min1, $max1]);
            })
            ->when(!is_null($min2) && !is_null($max2), function ($q) use ($min2, $max2) {
                $q->whereRaw('((price - discount_price) / price) * 100 BETWEEN ? AND ?', [$min2, $max2]);
            })

            ->when($sort, function ($q) use ($sort) {
                switch ($sort) {
                    case 'lth': // low to high price
                        $q->orderBy('discount_price', 'asc');
                        break;

                    case 'htl': // high to low price
                        $q->orderBy('discount_price', 'desc');
                        break;

                    case 'new': // newest first
                        $q->orderBy('created_at', 'desc');
                        break;

                    case 'old': // oldest first
                        $q->orderBy('created_at', 'asc');
                        break;

                    case 'az': // A-Z alphabetical
                        $q->orderBy('name', 'asc');
                        break;

                    case 'za': // Z-A alphabetical
                        $q->orderBy('name', 'desc');
                        break;

                    case 'shtl': // Highest saving % first
                        $q->orderByRaw('((price - discount_price) / price) DESC');
                        break;

                    case 'slth': // Lowest saving % first
                        $q->orderByRaw('((price - discount_price) / price) ASC');
                        break;
                }
            })
            ->get();

        return response()->json([
            'status' => true,
            'products' => $products
        ]);
    }



    // single product 
    public function single_product($id = null)
    {
        if ($id === null) {
            return redirect()->route('shop')->withErrors(['Product not found']);
        }

        $product = Product::with('category')->find($id);

        if (!$product) {
            return redirect()->route('shop')->withErrors(['Product not found']);
        }

        return view('frontend.pages.single_product_view', compact('product'));
    }



    // term & condition 

    public function term_and_condition()
    {
        return view('frontend.pages.term_and_conditions');
    }


    // forget password page method
    public function forgetpass()
    {
        return view('frontend/pages/Authentiocation/pages/forget_password');
    }

    // reset password page method
    public function resetPassword()
    {

        if (!session('reset_user_id')) {
            return redirect()->route('forgot.password')->withErrors(['Session expired, please try again']);
        }

        $username = session('name');

        return view('Frontend.Pages.reset-password', compact('username'));
    }

    // verification request page method
    public function verificationRequest()
    {
        return view('Frontend.Pages.verification-request');
    }

    // verification process page method
    public function verificationProcess()
    {
        return view('Frontend.Pages.verification-process');
    }

    //  registration page method
    public function register()
    {
        return view('frontend.pages.authentiocation.pages.sign_up');
    }

    //  login page method
    public function login()
    {
        return view('frontend.pages.authentiocation.pages.sign_in');
    }



    // categories page method
    public function categories()
    {
        $categories = Category::where('is_active', true)
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'status' => true,
            'categories' => $categories,
        ]);
    }
}
