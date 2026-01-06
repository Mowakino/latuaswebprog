<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\articles;
use App\Models\categories;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Mengambil jumlah data untuk ditampilkan di dashboard
        $countArticles = articles::count();
        $countCategories = categories::count();
        $countUsers = User::where('role', 'user')->count();

        return view('admin.dashboard', compact('countArticles', 'countCategories', 'countUsers'));
    }
    public function users()
    {
        // Mengambil semua user, diurutkan dari yang terbaru
        $users = \App\Models\User::latest()->get();

        return view('admin.users', compact('users'));
    }

    public function manageArticles()
    {
        $articles = articles::with(['category', 'user'])->latest()->get();
        return view('admin.articles', compact('articles'));
    }
}
