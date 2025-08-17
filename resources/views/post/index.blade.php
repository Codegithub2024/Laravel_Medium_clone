<x-app-layout>
    <div class="py-4">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">
                    <x-category-tabs/>
                </div>
            </div>
            <div class="mt-8 text-gray-900">
                @forelse ($posts as $p)
                    <x-post-item :post="$p" />
                @empty
                    <div class="mt-16 text-center">
                        <h1 class="text-2xl font-bold text-gray-500">No posts found</h1>
                    </div>
                @endforelse
            </div>

            {{ $posts->onEachSide(1)->links() }}
        </div>
    </div>
</x-app-layout>
