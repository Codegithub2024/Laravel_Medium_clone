<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            <div class="flex p-4 bg-white shadow sm:p-8 sm:rounded-lg">
                <div class="flex-1 pr-8">
                    <h1 class="mb-4 text-5xl">{{ $user->name }}</h1>

                    <div>
                        @forelse ($user->posts as $p)
                            <x-post-item :post="$p" />
                        @empty
                            <div class="mt-16 text-center">
                                <h1 class="text-2xl font-bold text-gray-500">No posts found</h1>
                            </div>
                        @endforelse
                    </div>
                </div>

                <x-follow-ctr :user="$user">
                    <x-user-avatar :user="$user" size="w-24 h-24" />
                    <h3>{{ $user->name }}</h3>
                    <p class="text-gray-500">
                        <span x-text="followersCount"></span> followers
                    </p>
                    <p>{{ $user->bio }}</p>

                    @if (auth()->user() && auth()->user()->id !== $user->id)
                        <div class="mt-4">
                            <button @click="follower"
                            class="px-4 py-2 text-white rounded-full bg-emerald-600"
                            :class="following ? 'bg-red-600' : 'bg-emerald-600'"
                            x-text="following ? 'Unfollow' : 'Follow'"></button>
                        </div>
                    @endif
                </x-follow-ctr>
            </div>
        </div>
    </div>
</x-app-layout>
