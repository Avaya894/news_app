<x-layout>
    <h1>News Dashboard</h1>
    <form action=" {{ route('news.store') }}" method="POST">
        @csrf
        @error('Title')
            <div>{{ $message }}</div>
        @enderror
        <label for="newstitle">Title:</label>
        <input type="text" id="newstitle" name="Title" placeholder="Title">
        <br>
        <label for="newsdescription">Description</label>
        <input type="text" id="newsdescription" name="Description" placeholder="Description">
        @error('Description')
            <div>{{ $message }}</div>
        @enderror
        <button type="submit">Submit</button>
    </form>

</x-layout>