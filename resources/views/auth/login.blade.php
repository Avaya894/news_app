<x-layout>

    User Login

    <form action=" {{ route('login.store') }}" method="POST">
        @csrf
        <label for="username">Username</label>
        <input type="text" id="username" name="UserName" placeholder="Username">
        <!-- @error('UserName')
            <div>{{ $message }}</div>
        @enderror -->
        <br>
        <label for="password">Password</label>
        <input type="password" id="password" name="Password" placeholder="Password">
        <button type="submit">Submit</button>
        @if($errors->any())
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        @endif
        
    </form>

</x-layout>