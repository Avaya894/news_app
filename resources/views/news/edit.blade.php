<x-layout>
    
    <div class="container">
        <header>
            <h1>News Dashboard</h1>
            <a href="{{ route('news.index') }}" class="btn btn-secondary">Back to News</a>
        </header>

        <main class="form-page">
            <div class="form-container">
                <h2>Add New News Article</h2>
                <form class="news-form" action=" {{ route('news.update.save', $news->NewsUUID) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @error('Title')
                        <div>{{ $message }}</div>
                    @enderror
                    <div class="form-group">
                        <label for="title">Title <span class="required">*</span></label>
                        <input type="text" id="title" name="Title" value="{{ $news->Title }}" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span></label>
                        <textarea id="description" name="Description" rows="8" placeholder="{{ $news->Description }}"
                            required></textarea>
                        <div class="textarea-footer">
                            <span class="word-count">0/5000 words</span>
                        </div>
                    </div>
                    @error('Description')
                        <div>{{ $message }}</div>
                    @enderror

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('news.index') }}"><button type="button"
                                class="btn btn-danger">Cancel</button></a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</x-layout>