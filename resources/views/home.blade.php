@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Hero Section / Breaking News -->
    @if(count($articles) > 0)
    <div class="relative rounded-2xl overflow-hidden shadow-2xl h-[400px] group cursor-pointer">
        <img src="{{ $articles[0]['urlToImage'] ?? 'https://via.placeholder.com/1200x400' }}" alt="{{ $articles[0]['title'] }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent flex flex-col justify-end p-8">
            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full w-max mb-3 uppercase tracking-wider">Top Story</span>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight max-w-3xl">
                {{ $articles[0]['title'] }}
            </h1>
            <p class="text-gray-200 mt-4 line-clamp-2 max-w-2xl">
                {{ $articles[0]['description'] }}
            </p>
            <div class="mt-6 flex items-center space-x-4">
                <a href="{{ $articles[0]['url'] }}" target="_blank" class="bg-white text-black px-6 py-2 rounded-lg font-bold hover:bg-gray-100 transition">Read Article</a>
                <span class="text-gray-300 text-sm italic">{{ \Carbon\Carbon::parse($articles[0]['publishedAt'])->diffForHumans() }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- Category Header -->
    <div class="flex items-center justify-between border-b border-gray-200 pb-4">
        <h2 class="text-2xl font-bold text-gray-900 capitalize">
            {{ request('category') ? request('category') : 'Latest Updates' }}
        </h2>
        <div class="hidden sm:flex space-x-2">
            @foreach($categories as $cat)
                <a href="{{ route('home', ['category' => $cat]) }}" 
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('category') == $cat ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ ucfirst($cat) }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- News Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse(array_slice($articles, 1) as $article)
            <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $article['urlToImage'] ?? 'https://via.placeholder.com/600x400' }}" alt="{{ $article['title'] }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-lg text-[10px] font-bold uppercase text-gray-800 tracking-widest shadow-sm">
                            {{ $article['source']['name'] ?? 'News' }}
                        </span>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2 hover:text-blue-600 transition cursor-pointer">
                        <a href="{{ $article['url'] }}" target="_blank">{{ $article['title'] }}</a>
                    </h3>
                    <p class="text-gray-500 text-sm mt-3 line-clamp-3">
                        {{ $article['description'] }}
                    </p>
                    <div class="mt-auto pt-6 flex items-center justify-between">
                        <span class="text-xs text-gray-400 font-medium italic">
                            {{ \Carbon\Carbon::parse($article['publishedAt'])->format('M d, Y') }}
                        </span>
                        <div class="flex space-x-2">
                            @auth
                                <form action="{{ route('bookmarks.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="title" value="{{ $article['title'] }}">
                                    <input type="hidden" name="url" value="{{ $article['url'] }}">
                                    <input type="hidden" name="image_url" value="{{ $article['urlToImage'] ?? '' }}">
                                    <input type="hidden" name="description" value="{{ $article['description'] ?? '' }}">
                                    <input type="hidden" name="source" value="{{ $article['source']['name'] ?? 'News' }}">
                                    <input type="hidden" name="published_at" value="{{ $article['publishedAt'] ?? '' }}">
                                    
                                    <button type="submit" class="p-2 text-gray-400 hover:text-blue-500 transition" title="Bookmark this">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                    </button>
                                </form>
                            @else
                                <button onclick="addToLocalBookmarks({{ json_encode($article) }})" class="p-2 text-gray-400 hover:text-blue-500 transition">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="bg-gray-50 rounded-2xl p-10 mx-auto max-w-md">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1l6 6v10a2 2 0 01-2 2zM9 7h1m-1 4h1m-1 4h1"></path></svg>
                    <h3 class="mt-4 text-sm font-medium text-gray-900">No articles found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or category filters.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<script>
    function addToLocalBookmarks(article) {
        let bookmarks = JSON.parse(localStorage.getItem('news_bookmarks') || '[]');
        if (!bookmarks.find(b => b.url === article.url)) {
            bookmarks.push(article);
            localStorage.setItem('news_bookmarks', JSON.stringify(bookmarks));
            alert('Article bookmarked locally!');
        } else {
            alert('Article already bookmarked.');
        }
    }

    // Auto-refresh every 5 minutes
    setTimeout(function() {
        window.location.reload();
    }, 300000);
</script>
@endsection
