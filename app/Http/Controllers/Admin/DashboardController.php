<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Language;
use App\Models\Order;
use App\Models\Snippet;
use App\Models\Tag;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();

        $snippets = Snippet::all();

        $snippets_count = $snippets->count();

        $monthly_income = Order::whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)
            ->where('status', 'completed')->sum('total_price');

        $language_count = Language::all()->count();
        $categories_count = Category::all()->count();
        $orders_count = Order::where('status', 'completed')->count();
        $tag_count = Tag::all()->count();

        return view('admin.dashboard', compact(['snippets_count', 'monthly_income', 'language_count', 'categories_count', 'orders_count', 'tag_count']));
    }

    protected function authorizeAdmin()
    {
        $user = auth()->user();
        if (!$user || $user->role->name == 'user') {
            abort(403, 'شما اجازه دسترسی به این صفحه را ندارید');
        }
    }


}
