@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-extrabold text-gray-900">Admin Dashboard</h2>
        <div class="flex space-x-4">
            <a href="{{ route('admin.articles.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg flex items-center shadow-lg transition transform hover:-translate-y-0.5">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Article
            </a>
            <a href="{{ route('admin.categories.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg flex items-center shadow-lg transition transform hover:-translate-y-0.5">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                New Category
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
            <h3 class="text-lg font-semibold opacity-80">Total Articles</h3>
            <p class="text-4xl font-bold mt-2">{{ $stats['articles_count'] }}</p>
            <a href="{{ route('admin.articles.index') }}" class="text-sm mt-4 inline-block text-white underline opacity-80 hover:opacity-100">Manage Articles &rarr;</a>
        </div>
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
            <h3 class="text-lg font-semibold opacity-80">Categories</h3>
            <p class="text-4xl font-bold mt-2">{{ $stats['categories_count'] }}</p>
            <a href="{{ route('admin.categories.index') }}" class="text-sm mt-4 inline-block text-white underline opacity-80 hover:opacity-100">Manage Categories &rarr;</a>
        </div>
        <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl p-6 text-white shadow-lg">
            <h3 class="text-lg font-semibold opacity-80">Registered Users</h3>
            <p class="text-4xl font-bold mt-2">{{ $stats['users_count'] }}</p>
            <span class="text-sm mt-4 inline-block opacity-80">Active Community</span>
        </div>
    </div>

    <!-- Quick Actions / Recent Activity could go here -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Quick Links</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.articles.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:text-blue-600 transition flex items-center justify-between group">
                <span class="font-medium">All Articles</span>
                <svg class="h-5 w-5 text-gray-400 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-indigo-500 hover:text-indigo-600 transition flex items-center justify-between group">
                <span class="font-medium">All Categories</span>
                <svg class="h-5 w-5 text-gray-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="p-4 border border-gray-200 rounded-lg hover:border-green-500 hover:text-green-600 transition flex items-center justify-between group">
                <span class="font-medium">View Live Site</span>
                <svg class="h-5 w-5 text-gray-400 group-hover:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection
