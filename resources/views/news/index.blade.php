<x-layout>
    
<h1>New DashBoard</h1>
    <a href="{{ route('news.create') }}"> Create News </a> 
    @foreach ($news as $newsItem)
        <div>
            <h2>{{ $newsItem->Title }}</h2>
            <p>{{ $newsItem->Description }}</p>
            <p>Created at: {{ $newsItem->InsertDate }}</p>
            <p>Author:{{ $newsItem->users->UserName }} </p>
            <a href = {{ route('news.edit', ['newsuuid' => $newsItem->NewsUUID]) }}> Edit News </a>
        </div>
    @endforeach

</x-layout>