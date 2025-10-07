<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostStoreRequest;
use App\Http\Requests\Admin\BlogPostUpdateRequest;
use App\Models\BlogPost;

class BlogAdminController extends Controller
{
    public function index() {
        $posts = BlogPost::orderByDesc('published_at')->paginate(20);
        return view('admin.blog.index', compact('posts'));
    }

    public function create() {
        return view('admin.blog.create');
    }

    public function store(BlogPostStoreRequest $request) {
        BlogPost::create($request->validated());
        return redirect()->route('admin.blog.index')->with('status', 'Пост создан');
    }

    public function edit(BlogPost $post) {
        return view('admin.blog.edit', compact('post'));
    }

    public function update(BlogPostUpdateRequest $request, BlogPost $post) {
        $post->update($request->validated());
        return redirect()->route('admin.blog.index')->with('status', 'Пост обновлён');
    }

    public function destroy(BlogPost $post) {
        $post->delete();
        return back()->with('status', 'Пост удалён');
    }
}
