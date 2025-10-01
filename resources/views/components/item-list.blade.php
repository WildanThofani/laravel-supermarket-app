<div class="w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow-sm bg-gray-800 border-gray-700">
    <a href="#">
        <img class="p-8 rounded-t-lg" src="{{ asset('images/egg.jpg') }}" alt="product image" />
    </a>
    <div class="px-5 pb-5">
        <a href="#">
            <h5 class="text-xl font-semibold tracking-tight text-gray-900 text-black">
                {{ $item->itemName }}
        </a>
        <div class="flex items-center justify-between">
            <span class="text-3xl font-bold text-gray-900 text-black">
                Rp. {{ $item->price }}
            </span>
            <a href="#"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">Add
                to cart</a>
        </div>
    </div>
</div>
