@props(['article'])

<div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col h-full">
    <div class="relative h-48 overflow-hidden">
        <img src="{{ $article->image_url ?? $article['urlToImage'] ?? 'https://via.placeholder.com/600x400' }}" alt="{{ $article->title ?? $article['title'] }}" class="w-full h-full object-cover">
        <div class="absolute top-4 left-4">
            <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-lg text-[10px] font-bold uppercase text-gray-800 tracking-widest shadow-sm">
                {{ $article->source ?? $article['source']['name'] ?? 'News' }}
            </span>
        </div>
    </div>
    <div class="p-6 flex-grow flex flex-col">
        <h3 class="text-lg font-bold text-gray-900 line-clamp-2 hover:text-blue-600 transition cursor-pointer">
            <a href="{{ $article->url ?? $article['url'] ?? route('articles.show', $article->id) }}" target="{{ isset($article->url) || isset($article['url']) ? '_blank' : '_self' }}">
                {{ $article->title ?? $article['title'] }}
            </a>
        </h3>
        <p class="text-gray-500 text-sm mt-3 line-clamp-3">
            {{ $article->description ?? $article['description'] }}
        </p>
        <div class="mt-auto pt-6 flex items-center justify-between">
            <span class="text-xs text-gray-400 font-medium italic">
                {{ \Carbon\Carbon::parse($article->published_at ?? $article['publishedAt'] ?? now())->format('M d, Y') }}
            </span>
            <div class="flex space-x-2">
                @if(isset($article->id))
                     {{-- Database Article --}}
                     @auth
                        <form action="{{ route('bookmarks.destroy', $article->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-400 hover:text-red-600 transition" title="Remove Bookmark">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 5a2 2 0 012-2h10a2 2 0 012 2v10a2 2 0 01-2 2H5l-1 1v-1H5a2 2 0 00-2-2V5z" clip-rule="evenodd" /></svg>
                            </button>
                        </form>
                     @endauth
                @endif
            </div>
        </div>
    </div>
</div>
