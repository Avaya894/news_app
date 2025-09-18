<x-layout>
    <h1>Edit News</h1>
    <form action=" {{ route('news.update.save', $news->NewsUUID) }}" method="POST">
        @csrf
        @method('PUT')
        @error('Title')
            <div>{{ $message }}</div>
        @enderror
        <label for="newstitle">Title:</label>
        <input type="text" id="newstitle" name="Title" placeholder="Title" value="{{ $news->Title }}">
        <br>
        <label for="newsdescription">Description</label>
        <input type="text" id="newsdescription" name="Description" placeholder="Description" value=" {{ $news->Description }}">
        @error('Description')
            <div>{{ $message }}</div>
        @enderror
        <button type="submit">Submit</button>
    </form>

</x-layout>