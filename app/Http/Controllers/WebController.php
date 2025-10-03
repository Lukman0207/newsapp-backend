<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{
    /**
     * Public news page
     */
    public function publicNews()
    {
        return view('public.news');
    }

    /**
     * Admin dashboard
     */
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Admin users management
     */
    public function adminUsers()
    {
        return view('admin.users.index');
    }

    /**
     * Admin create user
     */
    public function adminUsersCreate()
    {
        return view('admin.users.create');
    }

    /**
     * Admin news management
     */
    public function adminNews()
    {
        return view('admin.news.index');
    }

    /**
     * Admin create news
     */
    public function adminNewsCreate()
    {
        return view('admin.news.create');
    }

    /**
     * Admin edit news
     */
    public function adminNewsEdit($id)
    {
        return view('admin.news.edit', compact('id'));
    }

    /**
     * Reporter dashboard
     */
    public function reporterDashboard()
    {
        return view('reporter.dashboard');
    }

    /**
     * Reporter news management
     */
    public function reporterNews()
    {
        return view('reporter.news.index');
    }

    /**
     * Reporter create news
     */
    public function reporterNewsCreate()
    {
        return view('reporter.news.create');
    }

    /**
     * Reporter edit news
     */
    public function reporterNewsEdit($id)
    {
        return view('reporter.news.edit', compact('id'));
    }

    /**
     * User profile
     */
    public function profile()
    {
        return view('profile');
    }
}
