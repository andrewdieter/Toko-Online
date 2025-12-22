@extends('layout')
@section('content')

@php
    $product = App\Models\Product::first();
@endphp

{{-- HERO / FEATURED PRODUCT --}}
<section class="text-gray-600 body-font">
    <div class="container mx-auto px-5 py-24 flex flex-col md:flex-row items-center gap-12">

        {{-- Text --}}
        <div class="flex-1 flex flex-col text-center md:text-left">
            <h1 class="title-font sm:text-4xl text-3xl mb-4 font-bold text-gray-900">
                {{ $product->product_name }}
            </h1>
            <p class="leading-relaxed mb-6">
                {{ $product->product_description_short }}
            </p>

            <div class="flex justify-center md:justify-start gap-4">
                <button class="inline-flex text-white bg-orange-500 hover:bg-orange-600 py-2 px-6 rounded-lg text-lg">
                    Beli Sekarang
                </button>

                <a href="{{ route('product.detail', $product->id) }}">
                    <button class="inline-flex text-gray-700 bg-gray-100 hover:bg-gray-200 py-2 px-6 rounded-lg text-lg">
                        Lihat Detail
                    </button>
                </a>
            </div>
        </div>

        {{-- Image --}}
        <div class="flex-1 flex justify-center">
            <img 
                src="{{ $product->getFirstMediaUrl('product_images') }}"
            >
        </div>
    </div>
</section>

{{-- PRODUCT LIST --}}
<section class="text-gray-600 body-font">
    <div class="container px-5 py-24 mx-auto">
        
        <h1 class="text-5xl font-bold text-gray-900 text-center mb-15">
            PRODUK LAINNYA
        </h1>

        @php
            $products = App\Models\Product::all();
        @endphp

        <div class="flex flex-wrap -mx-4 -mb-10 text-center">

            @foreach ($products as $product)
                <div class="sm:w-1/2 mb-10 px-4">

                    {{-- Card Wrapper --}}
                    <div class="h-full flex flex-col">

                        {{-- Gambar --}}
                        <div class="rounded-lg h-64 overflow-hidden">
                            <img 
                                alt="content" 
                                class="h-full w-full object-cover object-center" 
                                src="{{ $product->getFirstMediaUrl('product_images') }}"
                            >
                        </div>

                        {{-- Judul --}}
                        <h2 class="title-font text-2xl font-medium text-gray-900 mt-6 mb-3">
                            {{ $product->product_name }}
                        </h2>

                        {{-- Deskripsi --}}
                        <p class="leading-relaxed text-base mb-4">
                            {{ $product->product_description_short }}
                        </p>

                        {{-- Button --}}
                        <div class="mt-auto flex justify-center">
                            <a 
                                href="{{ route('product.detail', $product->id) }}"
                                class="inline-flex bg-gray-100 text-gray-700 hover:bg-orange-200 py-2 px-6 
                                rounded-lg text-lg">Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
@endsection