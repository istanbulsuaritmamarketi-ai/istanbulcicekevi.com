<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-black text-2xl text-gray-800 leading-tight">Banner Düzenle</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $banner->title ?: $banner->placement_label }}</p>
            </div>
            <a href="{{ route('admin.banners.index', ['placement' => $banner->placement]) }}" class="text-xs font-bold text-gray-600 hover:text-gray-900 bg-gray-100 px-3.5 py-2 rounded-xl">
                ← Listeye Dön
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-200/80 p-6 sm:p-8">
                <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.banners._form')
                    <div class="mt-6 pt-5 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-black text-sm px-8 py-3 rounded-2xl shadow-sm transition-colors cursor-pointer">
                            Değişiklikleri Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
