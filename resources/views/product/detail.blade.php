@extends('layout')
@section('content')


<section class="text-gray-600 body-font overflow-hidden">
    <div class="container px-5 py-24 mx-auto">
        
        <div class="lg:w-4/5 mx-auto flex flex-wrap">

            {{-- Product Image --}}
            <img 
                alt="ecommerce" 
                class="lg:w-1/2 w-full lg:h-auto h-64 object-cover object-center rounded" 
                src="{{ $product->getFirstMediaUrl('product_images') }}"
            />

            <div class="lg:w-1/2 w-full lg:pl-10 lg:py-6 mt-6 lg:mt-0">

                {{-- Title --}}
                <h1 class="text-gray-900 text-3xl title-font font-medium mb-1">
                    {{ $product->product_name }}
                </h1>

                {{-- Rating --}}
                <div class="flex mb-4">
                    <span class="flex items-center space-x-1">
                        @for ($i = 0; $i < 4; $i++)
                            <svg class="w-4 h-4 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        @endfor
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <span class="text-gray-600 ml-3">4 Reviews</span>
                    </span>

                    {{-- Social Icons --}}
                    <span class="flex ml-3 pl-3 py-2 border-l-2 border-gray-200 space-x-3">
                        
                        <a class="text-gray-500">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                            </svg>
                        </a>

                        <a class="text-gray-500">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                            </svg>
                        </a>

                        <a class="text-gray-500">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                            </svg>
                        </a>

                    </span>
                </div>

                {{-- Description --}}
                <p class="leading-relaxed mb-6">
                    {{ $product->product_description_short }}
                </p>

                {{-- Price + Buttons --}}
                <div class="flex items-center pb-5 border-b-2 border-gray-100 mb-5"></div>

                <div class="flex items-center">
                    <span class="title-font font-medium text-2xl text-gray-900">
                        $ {{ number_format($product->price, 0, ',', '.') }}
                    </span>

                    <form action="{{ route('cart.add') }}" method="POST" 
                        class="flex ml-auto items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" 
                            value="{{ $product->id }}">
                            <button type="submit" class="text-white 
                            bg-orange-500 border-0 py-2 px-6 
                            focus:outline-none hover:bg-orange-600 rounded">
                            Beli Produk</button>
                    </form>

                    <button 
                        class="rounded-full w-10 h-10 bg-gray-200 inline-flex items-center justify-center text-gray-500 ml-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
