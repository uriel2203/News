@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between border-b border-gray-200 pb-4">
        <h2 class="text-3xl font-extrabold text-gray-900">Your Bookmarks</h2>
        <span id="bookmark-count" class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">0 Articles</span>
    </div>

    <!-- Bookmarks Grid -->
    <div id="bookmarks-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- JS will populate this for guests, Blade for logged-in users -->
        @auth
            @forelse($bookmarks as $bookmark)
                @include('components.news-card', ['article' => $bookmark->article])
            @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-gray-500">You haven't saved any articles yet.</p>
                </div>
            @endforelse
        @endauth
    </div>

    <div id="guest-no-bookmarks" class="hidden col-span-full py-20 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
        <h3 class="mt-4 text-sm font-medium text-gray-900">No bookmarks found</h3>
        <p class="mt-1 text-sm text-gray-500">Your saved articles will appear here.</p>
        <a href="{{ route('home') }}" class="mt-6 inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Browse News
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @guest
            loadLocalBookmarks();
        @else
            document.getElementById('bookmark-count').textContent = '{{ $bookmarks->count() }} Articles';
        @endguest
    });

    function loadLocalBookmarks() {
        const container = document.getElementById('bookmarks-container');
        const emptyState = document.getElementById('guest-no-bookmarks');
        const countBadge = document.getElementById('bookmark-count');
        
        let bookmarks = JSON.parse(localStorage.getItem('news_bookmarks') || '[]');
        
        if (bookmarks.length === 0) {
            emptyState.classList.remove('hidden');
            return;
        }

        countBadge.textContent = `${bookmarks.length} Articles`;

        bookmarks.forEach((article, index) => {
            const card = createBookmarkCard(article, index);
            container.innerHTML += card;
        });
    }

    function createBookmarkCard(article, index) {
        return `
            <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col" id="bookmark-${index}">
                <div class="relative h-48 overflow-hidden">
                    <img src="${article.urlToImage || 'https://via.placeholder.com/600x400'}" alt="${article.title}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2">
                        <a href="${article.url}" target="_blank">${article.title}</a>
                    </h3>
                    <p class="text-gray-500 text-sm mt-3 line-clamp-3">${article.description || ''}</p>
                    <div class="mt-auto pt-6 flex items-center justify-between">
                        <button onclick="removeLocalBookmark(${index})" class="text-red-500 hover:text-red-700 text-sm font-medium">Remove</button>
                    </div>
                </div>
            </div>
        `;
    }

    function removeLocalBookmark(index) {
        let bookmarks = JSON.parse(localStorage.getItem('news_bookmarks') || '[]');
        bookmarks.splice(index, 1);
        localStorage.setItem('news_bookmarks', JSON.stringify(bookmarks));
        location.reload();
    }
</script>
@endsection
