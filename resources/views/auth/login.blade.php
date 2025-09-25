<x-layout>

    <div class="container">

        <main class="form-page">
            <div class="form-container">
                <h2>User Login</h2>
                <form class="form-group" action=" {{ route('login.store') }}" method="POST">
                    @csrf
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Username">


                    <label for="password">password</label>
                    <input type="password" id="password" name="password" placeholder="password">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    @if($errors->any())
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    @endif

                </form>


                <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
            </div>
    </div>
    </main>
</x-layout>