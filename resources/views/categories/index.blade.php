<x-layout>
    @auth
        <div class="container">
            <header>
                <h1>category Dashboard</h1>
                <h3>Welcome! {{ Auth::user()->username  }}</h3>
                <form method="POST" action={{ route('logout') }}>
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
                <a href="{{ route('news.index') }}" class="btn btn-primary">View News</a>
                <a href="{{ route('category.create') }}" class="btn btn-primary">Add category</a>
            </header>

            <main>
                <div class="category-container">
                    <!-- News Item 1 -->
                    @foreach ($categories as $category)
                        <article class="category-card">
                            <div class="category-content">
                                <div class="category-header">
                                    <h2 class="category-title">{{ $category->category }}</h2>
                                    <div class="category-actions">
                                        <!-- <a href={{ route('category.show', ['category' => $category->category_id]) }}
                                            class="btn btn-secondary m-4"> Show </a> -->
                                        <a href={{ route('category.edit', ['category' => $category->category_id]) }}
                                            class="btn btn-secondary"> Edit </a>
                                        <form method="POST" action={{ route('category.destroy', $category) }} class="m-4">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" value="{{ $category->category_id }}" name="category_id">
                                            <button type="submit" class="btn btn-secondary">Delete</button>
                                        </form>
                                    </div>

                                </div>
                                <p class="category-description">{{ $category->tags }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </main>
        </div>

    @endauth

    @guest
        <h3>Please login to view the categories!</h3>
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
    @endguest
</x-layout>