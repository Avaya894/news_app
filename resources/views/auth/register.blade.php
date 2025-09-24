<x-layout>
    <div class="container">

        <main class="form-page">
            <div class="form-container">
                <h2>User Register</h2>
                <form class="add-comment-form" action=" {{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="UserName" placeholder="Username">
                        @error('UserName')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="Password" placeholder="Password">
                    </div>
                    <button type="submit" class="btn btn-secondary">Submit</button>
                </form>
                
                <a href=" {{ route('login') }}" class="btn btn-primary">Login</a>
            </div>

        </main>
</x-layout>