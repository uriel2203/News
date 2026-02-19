<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'articles_count' => Article::count(),
            'categories_count' => Category::count(),
            'users_count' => User::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}
