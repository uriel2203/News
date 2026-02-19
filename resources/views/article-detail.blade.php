@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="relative rounded-2xl overflow-hidden shadow-2xl h-[500px]">
        <img src="{{ $article->image_url ?? 'https://via.placeholder.com/1200x600' }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/20 flex flex-col justify-end p-8">
            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full w-max mb-3 uppercase tracking-wider">
                {{ $article->category->name ?? $article->category_id ?? 'News' }}
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight">
                {{ $article->title }}
            </h1>
            <p class="text-gray-200 mt-4 text-lg">
                {{ $article->description }}
            </p>
            <div class="mt-6 flex items-center space-x-4 text-white/80">
                <span>By {{ $article->source ?? 'GlobalNews' }}</span>
                <span>&bull;</span>
                <span>{{ \Carbon\Carbon::parse($article->published_at)->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 md:p-12">
        <div class="prose prose-lg prose-blue max-w-none">
            {!! nl2br(e($article->content)) !!}
        </div>

        @if($article->url)
            <div class="mt-8 border-t pt-8">
                <a href="{{ $article->url }}" target="_blank" class="inline-flex items-center text-blue-600 font-bold hover:underline">
                    Read original article
                    <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>
        @endif
        
        <div class="mt-8 pt-8 border-t flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-900 font-medium flex items-center">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to News
            </a>
            
            @auth
                 <!-- Check if bookmarked and show toggle accordingly - logic can be refined -->
                <form action="{{ route('bookmarks.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="article_id" value="{{ $article->id }}">
                    <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center transition">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        Bookmark
                    </button>
                </form>
            @endauth
        </div>
    </div>
</div>
@endsection
