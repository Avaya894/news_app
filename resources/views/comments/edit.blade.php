<x-layout>
    @auth
        <div class="container">
            <header>
                <h1>Comment Form</h1>
                <a href="{{ route('comment.index') }}" class="btn btn-secondary">Back to Comments</a>
            </header>

            <main class="form-page">
                <div class="form-container">
                    <div class="comments-section">
                        <h3>Comments</h3>
                        <form class="add-comment-form" action="{{ route('comment.update', $comment) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <h4>Edit a Comment</h4>
                            <input type="hidden" name="NewsUUID" value="{{ $comment->NewsUUID }}">
                            <div class="form-group">
                                <textarea placeholder="Your Comment" name="Description" required>
                                    {{ $comment->Description ?? ''}}
                                </textarea>
                            </div>
                            <button type="submit" class="btn btn-secondary">Submit Comment</button>
                        </form>
                    </div>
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