<div class="flex mb-8 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
    <div class="flex-1 p-5">
        <a
            href="{{ route('post.show', [
                'username' => $post->user->username,
                'post' => $post->slug,
            ]) }}">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                {{ $post->title }}
            </h5>
        </a>
        <div class="mb-3 font-normal text-gray-700 dark:text-gray-400">
            {{ Str::words($post->content, 20) }}
        </div>
        <div class="flex items-center gap-4 text-sm text-gray-500">
            by
            <a href="{{ route('profile.show', $post->user->username) }}"
                class="text-blue-500 hover:underline">
                {{ $post->user->name }}
            </a>
            at
            {{ $post->created_at->format('M d, Y') }}
            <span class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-thumbs-up-icon lucide-thumbs-up">
                    <path d="M7 10v12" />
                    <path
                        d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
                </svg>
                {{ $post->claps_count }}
            </span>

        </div>
    </div>
    <a
        href="{{ route('post.show', [
            'username' => $post->user->username,
            'post' => $post->slug,
        ]) }}">
        <img class="object-cover w-48 h-full rounded-r-lg max-h-64" src="{{ $post->imageURL() }}" alt="" />
    </a>
</div>
