<x-app-layout>
    <div class="py-4">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-8 overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <h1 class="mb-4 text-3xl font-bold">{{ $post->title }}</h1>

                <div class="flex gap-4">
                    {{-- user avatar --}}
                    <x-user-avatar :user="$post->user" />

                    {{-- user info --}}

                    <x-follow-ctr :user="$post->user">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('profile.show', $post->user) }}" class="hover:underline">
                                {{ $post->user->name }}
                            </a>
                            @auth
                                &middot;
                                <button :class="following ? 'text-red-500' : 'text-emerald-500'"
                                    x-text="following ? 'Unfollow' : 'Follow'" @click="follower()">
                                </button>
                            @endauth
                        </div>
                        <div class="flex gap-2 text-sm text-gray-500">
                            {{ $post->readTime() }}
                            &middot;
                            {{ $post->created_at->format('M d, Y') }}
                        </div>
                    </x-follow-ctr>
                    {{-- user avatar --}}

                </div>

                @auth
                    @if (auth()->user()->id === $post->user_id)
                        <div class="flex items-center gap-2 p-4 mt-4 border-t border-b border-gray-200">
                            <x-primary-button href="{{ route('post.edit', $post) }}">edit post</x-primary-button>
                            <form action="{{ route('post.destroy', $post) }}" method="POST">
                                @csrf
                                @method('delete')
                                <x-danger-button>delete post</x-danger-button>
                            </form>
                        </div>
                    @endif
                @endauth

                {{-- clap section --}}
                <x-clap-button :post="$post" />
                {{-- clap section --}}

                {{-- content section --}}
                <div class="mt-8">
                    <img src="{{ $post->imageURL() }}" alt="{{ $post->title }}"
                        class="object-cover w-full mb-4 rounded-lg">
                    <div class="mt-4">
                        {{ $post->content }}
                    </div>
                </div>

                <div class="mt-8">
                    <span class="px-4 py-2 rounded-full bg-neutral-200">
                        {{ $post->category->name }}
                    </span>
                </div>
                {{-- content section --}}

                {{-- clap section --}}
                <x-clap-button :post="$post" />
                {{-- clap section --}}
            </div>
        </div>
    </div>
</x-app-layout>
