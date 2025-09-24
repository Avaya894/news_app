<x-layout>
    @auth
        <div class="container">
            <header>
                <h1>Category Dashboard</h1>
                <h3>Welcome! {{ Auth::user()->UserName  }}</h3>
                <form method="POST" action={{ route('logout') }}>
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
                <a href="{{ route('news.index') }}" class="btn btn-primary">View News</a>
                <a href="{{ route('category.create') }}" class="btn btn-primary">Add Category</a>
            </header>

            <main>
                <div class="category-container">
                    <!-- News Item 1 -->
                        <article class="category-card">
                            <div class="category-content">
                                <div class="category-header">
                                    <h2 class="category-title">{{ $category->Category }}</h2>
                                    <div class="category-actions">
                                        <a href={{ route('category.edit', ['category' => $category->CategoryUUID]) }}
                                            class="btn btn-secondary"> Edit </a>
                                        <form method="POST" action={{ route('category.destroy', $category->CategoryUUID) }} class="m-4">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" value="{{  $category->CategoryUUID }}" name="CategoryUUID">
                                            <button type="submit" class="btn btn-secondary">Delete</button>
                                        </form>
                                    </div>

                                </div>
                                <p class="category-description">{{ $category->Tags }}</p>
                            </div>
                        </article>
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