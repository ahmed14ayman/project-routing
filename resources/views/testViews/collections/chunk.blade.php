@foreach(collect($users)->chunk(2) as $chunk)

<div class="row">
    @foreach($chunk as $user)
        <div style="text-indent: 20px"> {{ $user['name'] }}</div>
    @endforeach
</div>

@endforeach