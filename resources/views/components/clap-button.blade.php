@props(['post'])

@auth
<div x-data="{
    hasClapped: {{ auth()->user()->hasClapped($post) ? 'true' : 'false' }},
    count: {{ $post->claps()->count() }},
    clap() {
        axios.post('/clap/{{ $post->id }}')
            .then(res => {
                this.hasClapped = !this.hasClapped;
                this.count = res.data.count;
            })
            .catch(err => {
                console.log(err);
            })
    }
}" class="p-4 mt-8 border-t border-b">
    <button @click="clap()" class="flex gap-2 text-gray-500 hover:text-gray-700">
        <template x-if="hasClapped">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-thumbs-up-icon lucide-thumbs-up">
                <path d="M7 10v12" />
                <path
                    d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
            </svg>
        </template>
        <template x-if="!hasClapped">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-thumbs-up-icon lucide-thumbs-up">
                <path d="M7 10v12" />
                <path
                    d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
            </svg>
        </template>
        <span x-text="count"></span>
    </button>
</div>
@endauth
