<x-layout>

    User Login/SignUp

    <form action=" {{ route('register.store') }}" method="POST">
        @csrf
        <label for="username">Username</label>
        <input type="text" id="username" name="UserName" placeholder="Username">
        @error('UserName')
            <div>{{ $message }}</div>
        @enderror
        <br>
        <label for="password">Password</label>
        <input type="password" id="password" name="Password" placeholder="Password">
        <button type="submit">Submit</button>
    </form>

</x-layout>