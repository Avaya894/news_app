<x-layout>
    @auth
        <div class="container">
            <header>
                <h1>News Dashboard</h1>
                <h3>Welcome! {{ Auth::user()->UserName  }}</h3>
                <form method="POST" action={{ route('logout') }}>
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
                <a href="{{ route('news.create') }}" class="btn btn-primary">Add News</a>
                <a href="{{ route('category.index') }}" class="btn btn-primary">View Category</a>
            </header>

            <main>
                <article class="news-card">
                    <div class="news-container">
                        <!-- News Item 1 -->
                        <div class="comments-section">
                            <h3>Comments</h3>
                            @foreach ($comments as $comment)
                                <div class="comments-list">
                                    <div class="comment">
                                        <div class="comment-meta">
                                            <span class="comment-author">{{$comment->users->UserName}}</span>
                                            <span class="comment-date">{{ $comment->InsertDate->format('d M, Y')  }}</span>
                                        </div>
                                        <p class="comment-text">{{ $comment->Description }}</p>
                                    </div>
                                    <div class="comment-actions">
                                        <a href={{ route('comment.show', ['comment' => $comment->CommentUUID]) }}
                                            class="btn btn-secondary m-4"> View </a>
                                        <a href={{ route('comment.edit', ['comment' => $comment->CommentUUID]) }}
                                            class="btn btn-secondary m-4"> Edit </a>
                                        <form method="POST" action={{ route('comment.destroy', $comment) }} class="m-4">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" value="{{  $comment->CommentUUID }}" name="CommentUUID">
                                            <button type="submit" class="btn btn-secondary">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
            </main>
        </div>
    @endauth

    @guest
        <h3>Please login to view the news!</h3>
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
    @endguest
</x-layout>