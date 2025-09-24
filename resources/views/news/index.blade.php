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
                <div class="news-container">
                    <!-- News Item 1 -->
                    @foreach ($news as $newsItem)
                        <article class="news-card">
                            <div class="news-content">
                                <div class="news-header">
                                    <h2 class="news-title">{{ $newsItem->Title }}</h2>
                                    <div class="news-actions">
                                        <a href={{ route('news.show', ['newsuuid' => $newsItem->NewsUUID]) }}
                                            class="btn btn-secondary m-4"> View </a>
                                        <a href={{ route('news.edit', ['newsuuid' => $newsItem->NewsUUID]) }}
                                            class="btn btn-secondary m-4"> Edit </a>
                                        <form method="POST" action={{ route('news.destroy') }} class="m-4">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" value="{{ $newsItem->NewsUUID }}" name="NewsUUID">
                                            <button type="submit" class="btn btn-secondary">Delete</button>
                                        </form>
                                    </div>
                                </div>
                                <p class="news-description">{{ $newsItem->Description }}</p>
                                <div class="news-meta">
                                    <span class="author">By {{ $newsItem->users->UserName }}</span>
                                    <span class="date">{{ $newsItem->InsertDate->format('d M, Y') }}</span>
                                </div>
                            </div>

                            <div class="comments-section">
                                <h3>Comments</h3>
                                <div class="comments-list">
                                    @foreach ($newsItem->comments as $comment)
                                        <div class="comment">
                                            <div class="comment-meta">
                                                <span class="comment-author">{{$comment->users->UserName}}</span>
                                                <span class="comment-date">{{ $comment->InsertDate->format('d M, Y')  }}</span>
                                            </div>
                                            <p class="comment-text">{{ $comment->Description }}</p>
                                        </div>
                                    @endforeach

                                </div>

                                <form class="add-comment-form" action="{{ route('comment.store') }}" method="POST">
                                    <h4>Add a Comment</h4>
                                    @csrf
                                    <input type="hidden" name="NewsUUID" value="{{ $newsItem->NewsUUID }}">
                                    <div class="form-group">
                                        <input type="text" placeholder="Your Name" name="UserName" required>
                                    </div>
                                    <div class="form-group">
                                        <textarea placeholder="Your Comment" name="Description" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-secondary">Submit Comment</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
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