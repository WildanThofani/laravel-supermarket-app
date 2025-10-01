<x-app-layout>
    <livewire:styles />
    <livewire:scripts />
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($items as $item)
                        <div
                            class="w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow-sm bg-gray-800 border-gray-700">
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
                                    <form method="POST" action="{{ route('cart.store') }}">
                                        @csrf
                                        <input type="hidden" name="itemName" value="{{ $item->name }}">
                                        <input type="hidden" name="price" value="{{ $item->price }}">
                                        <input type="hidden" name="qty" value=1>

                                        <button type="submit"
                                            class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg px-5 py-2.5">
                                            Add to cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>





            </div>
        </div>
    </div>
</x-app-layout>
