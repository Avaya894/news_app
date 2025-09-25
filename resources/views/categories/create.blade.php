<x-layout>
    @auth
        <div class="container">
            <header>
                <h1>category Form</h1>
                <a href="{{ route('news.index') }}" class="btn btn-secondary">Back to News</a>
            </header>

            <main class="form-page">
                <div class="form-container">
                    <h2>Add category</h2>
                    <form class="news-form" action=" {{ route('category.store') }}" method="POST">
                        @csrf
                        @error('category')
                            <div>{{ $message }}</div>
                        @enderror
                        <div class="form-group">
                            <label for="category">category <span class="required">*</span></label>
                            <input type="text" id="category" name="category" placeholder="Enter category" required>
                        </div>

                        <div class="form-group">
                            <label for="category-tag">Tag</label>
                            <textarea id="category-tag" name="tags" rows="8" placeholder="Enter tags (optional)"></textarea>
                        </div>
                        @error('tags')
                            <div>{{ $message }}</div>
                        @enderror

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Add category</button>
                            <a href="{{ route('category.index') }}"><button type="button"
                                    class="btn btn-danger">Cancel</button></a>
                        </div>
                    </form>
                </div>
            </main>
        </div>

    @endauth

    @guest
        <h3>Please login to view the news!</h3>
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
    @endguest
</x-layout>