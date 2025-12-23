<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classification;
use App\Models\Category;
use App\Models\Book;
use App\Models\Type;

class DashboardController extends Controller
{
    public function index()
    {
        // counts (note: variable names kept as you provided)
        $classification = Classification::count();
        $category = Category::count();
        $type = Type::count();
        $book = Book::count();

        // chart data: labels and values
        $chartlabel = Classification::pluck('name'); // collection of names
        $chartvalues = Classification::withCount('categories')->pluck('categories_count'); // collection of ints

        // optionally pass a small recent categories list for the table (not required)
        $recentCategories = Category::with('classification')->latest()->take(8)->get();

        // pass everything to view
        return view('Admin.Dashboard.index', compact([
            'classification',
            'category',
            'type',
            'book',
            'chartlabel',
            'chartvalues',
            'recentCategories'
        ]));
    }
}
