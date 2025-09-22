<x-layout>
    @foreach ($users as $user)
        <div class="user-card">
            <h2>{{ $user->UserName }}</h2>
            <p>Registered on: {{ $user->InsertDate->format('d M, Y') }}</p>
        </div>
    
    @endforeach
</x-layout>