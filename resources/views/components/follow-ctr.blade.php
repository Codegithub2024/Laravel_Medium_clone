@props(["user" => 0])

<div {{ $attributes }} x-data="{
    following: {{ $user->isFollowedBy(auth()->user()) ? 'true' : 'false' }},
    followersCount: {{ $user->followers()->count() }},
    follower() {
        this.following = !this.following;
        axios.post('/follow/{{ $user->id }}')
            .then(res => {
                console.log(res.data);
                this.followersCount = res.data.followersCount;
            })
            .catch(err => {
                console.log(err);
            });
    }
}" class="border-l w-[320px] px-8">
{{ $slot }}
</div>
