<x-layout>
    @auth
        <div class="container">
            <header>
                <h1>News Dashboard</h1>
                <a href="{{ route('news.index') }}" class="btn btn-secondary">Back to News</a>
            </header>

            <main class="form-page">
                <div class="form-container">
                    <h2>Add New News Article</h2>
                    <form class="news-form" action=" {{ route('news.store') }}" method="POST">
                        @csrf
                        @error('title')
                            <div>{{ $message }}</div>
                        @enderror
                        <div class="form-group">
                            <label for="title">title <span class="required">*</span></label>
                            <input type="text" id="title" name="title" placeholder="Enter news title" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description <span class="required">*</span></label>
                            <textarea id="description" name="description" rows="8"
                                placeholder="Enter detailed news description" required></textarea>
                            <div class="textarea-footer">
                                <span class="word-count">0/5000 words</span>
                            </div>
                        </div>
                        @error('description')
                            <div>{{ $message }}</div>
                        @enderror

                        <div class="form-group">
                            <label for="published">Publish status <span class="required">*</span></label>
                            <select name="publish" id="published" class="btn btn-secondary" required>
                                <option value="Published">Publish</option>
                                <option value="Unpublished">Unpublish</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('news.index') }}"><button type="button"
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