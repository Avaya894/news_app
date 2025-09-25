<x-layout>
    @auth
        <div class="container">
            <header>
                <h1>News Dashboard</h1>
                <h3>Welcome! {{ Auth::user()->username  }}</h3>
                <form method="POST" action={{ route('logout') }}>
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
                <a href="{{ route('news.create') }}" class="btn btn-primary">Add News</a>
                <a href="{{ route('category.index') }}" class="btn btn-primary">View Category</a>
            </header>

            <main>
                <div class="news-container">
                    <!-- News Item 1 -->
                        <article class="news-card">
                            <div class="news-content">
                                <div class="news-header">
                                    <h2 class="news-title">{{ $news->title }}</h2>
                                    <div class="news-actions">
                                        <a href={{ route('news.edit', $news->news_id) }}
                                            class="btn btn-secondary"> Edit News </a>
                                    </div>
                                </div>
                                <p class="news-description">{{ $news->description }}</p>
                                <div class="news-meta">
                                    <span class="author">By {{ $news->users->username }}</span>
                                    <span class="date">{{ $news->created_at->format('d M, Y') }}</span>
                                </div>
                            </div>

                            <div class="comments-section">
                                <h3>Comments (3)</h3>
                                <div class="comments-list">
                                    @foreach ($news->comments as $comment)
                                        <div class="comment">
                                            <div class="comment-meta">
                                                <span class="comment-author">{{$comment->users->username}}</span>
                                                <span class="comment-date">{{ $comment->created_at->format('d M, Y')  }}</span>
                                            </div>
                                            <p class="comment-text">{{ $comment->description }}</p>
                                        </div>
                                    @endforeach

                                </div>

                                <form class="add-comment-form" action="{{ route('comment.store') }}" method="POST">
                                    <h4>Add a Comment</h4>
                                    @csrf
                                    <input type="hidden" name="news_id" value="{{ $news->news_id }}">
                                    <div class="form-group">
                                        <input type="text" placeholder="Your Name" name="username" required>
                                    </div>
                                    <div class="form-group">
                                        <textarea placeholder="Your Comment" name="description" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-secondary">Submit Comment</button>
                                </form>
                            </div>
                        </article>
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