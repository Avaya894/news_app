@php
    function short($text, $length = 50)
    {
        return \Illuminate\Support\Str::limit($text, $length);
    }
@endphp

<x-layout>
    @auth

        @if (auth()->user()->isAdmin())
            <div class="container">
                <header>
                    <h1>News Dashboard</h1>
                    <div class="user-info">
                        <div class="welcome-message">Welcome, <strong>{{ auth()->user()->UserName }}</strong>!</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                </header>

                <main>
                    <div class="dashboard-header">
                        <div>
                            <h2>All News Articles</h2>
                            <p>Manage your news content and status below</p>
                        </div>
                        <a href="{{ route('news.create') }}" class="btn btn-primary">+ Add News</a>
                    </div>

                    <div class="table-container">
                        <div class="table-header">
                            <h3>News Articles</h3>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Publish Status</th>
                                    <th>Status (Toggle)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($news as $newsItem)
                                    <tr>
                                        <td>{{ short($newsItem->Title, 35)  }}</td>
                                        <td class="desc-cell">{{ short($newsItem->Description, 50) }}...</td>
                                        <td>{{ $newsItem->InsertDate->format('d M, Y') }}</td>
                                        <td><span class="status-badge status-published">{{ $newsItem->Publish }}</span></td>
                                        <td>
                                            <form class="news-form" action=" {{ route('news.updatePublishStatus', $newsItem) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <label class="switch">
                                                    <input type="checkbox" name="Status" value="On" onChange="this.form.submit()" {{ $newsItem->Status === 'On' ? 'checked' : '' }}>
                                                    <span class="slider"></span>
                                                </label>
                                            </form>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('news.show', $newsItem->NewsUUID) }}"
                                                    class="btn btn-secondary btn-icon btn-view">View</a>
                                                <a href="{{ route('news.edit', $newsItem->NewsUUID) }}"
                                                    class="btn btn-secondary btn-icon btn-edit">Edit</a>
                                                <form method="POST" action={{ route('news.destroy', $newsItem->NewsUUID) }}>
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" value="{{ $newsItem->NewsUUID }}" name="NewsUUID">
                                                    <button type="submit"
                                                        class="btn btn-secondary btn-icon btn-delete">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </main>
            </div>
        @else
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
                            @if ($newsItem->Publish === 'Published' && $newsItem->Status === 'On')


                                <article class="news-card">
                                    <div class="news-content">
                                        <div class="news-header">
                                            <h2 class="news-title">{{ $newsItem->Title }}</h2>
                                            <div class="news-actions">
                                                <a href={{ route('news.show', $newsItem->NewsUUID) }} class="btn btn-secondary m-4">
                                                    View </a>
                                                <a href={{ route('news.edit', $newsItem->NewsUUID) }} class="btn btn-secondary m-4">
                                                    Edit </a>
                                                <form method="POST" action={{ route('news.destroy', $newsItem->NewsUUID) }} class="m-4">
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
                                                <textarea placeholder="Your Comment" name="Description" required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-secondary">Submit Comment</button>
                                        </form>
                                    </div>
                                </article>
                            @endif
                        @endforeach
                    </div>
                </main>
            </div>
        @endif
    @endauth

    @guest
        <h3>Please login to view the news!</h3>
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
    @endguest
</x-layout>