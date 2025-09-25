<x-layout>
    <div class="container">

        <main class="form-page">
            <div class="form-container">
                <h2>User Register</h2>
                <form class="add-comment-form" action=" {{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Username">
                        @error('username')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">password</label>
                        <input type="password" id="password" name="password" placeholder="password">
                    </div>
                    <button type="submit" class="btn btn-secondary">Submit</button>
                </form>
                
                <a href=" {{ route('login') }}" class="btn btn-primary">Login</a>
            </div>

        </main>
</x-layout>