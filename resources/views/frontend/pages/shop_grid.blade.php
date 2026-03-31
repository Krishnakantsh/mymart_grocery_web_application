@extends('frontend.layouts.main')


@section('title', 'MyMart: Home')




@section('content')


    <!-- Body Start -->
    <div class="wrapper">
        <div class="gambo-Breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Vegetables & Fruits</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="all-product-grid">
            <div class="container">
                <div class="row gap-4">

                    <div class="col-lg-12">
                        <div class="product-top-dt">
                            <div class="product-left-title">
                                <h2>Our Products </h2>
                            </div>

                            <a href="#" class="filter-btn" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasFilter" aria-controls="offcanvasFilter">Filters</a>
                            <div class="product-sort main-form">
                                <select class="selectpicker" data-width="25%">
                                    <option value="new">Newest First</option>
                                    <option value="old">Oldest First</option>
                                    <option value="az">Alphabetical(A->Z)</option>
                                    <option value="za">Alphabetical(Z->A)</option>
                                    <option value="lth">Price - Low to High</option>
                                    <option value="htl">Price - High to Low</option>
                                    <option value="shtl">Saving - High to Low</option>
                                    <option value="slth">Saving - Low to High</option>
                                </select>
                            </div>
                        </div>
                    </div>
                        <div class="col-lg-12">
                          <div class="search-by-catgory border border-muted  rounded">
                            <div class="ui search">
                                <div class="ui left icon input swdh10 position-relative">
                                    <input class="prompt srch10 form-control" id="productSearch" type="text" placeholder="Search by product name (Atleast 2 Letters)">
                                    <i class="uil uil-search icon icon1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="product-list-view">
                    <div class="row"  id="product-list-container"  >
                     
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Body End -->
@endsection


