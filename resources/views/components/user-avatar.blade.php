@props(['user', 'size' => 'w-12 h-12'])

@if ($user->image)
    <img src="{{ $user->imageURL() }}" alt="{{ $user->name }}"
        class="object-cover object-top {{ $size }} border-2 rounded-full border-opacity-10">
@else
    <img src="https://image.pngaaa.com/615/5258615-middle.png" alt="Dummy avatar"
        class="object-cover object-top {{ $size }} border-2 rounded-full shadow-xl border-opacity-10">
@endif


