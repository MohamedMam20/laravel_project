<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct()
    {
        session(['posts' => [
            ['id' => 1, 'title' => 'Learn PHP', 'description' => 'Intro to PHP', 'posted_by' => 'Ahmed', 'created_at' => '2025-08-10'],
            ['id' => 2, 'title' => 'Solid Principles', 'description' => 'Object-oriented principles', 'posted_by' => 'Mohamed', 'created_at' => '2025-08-12'],
            ['id' => 3, 'title' => 'Design Patterns', 'description' => 'Reusable solutions', 'posted_by' => 'Ali', 'created_at' => '2025-0-13'],
        ]]);
    }

    public function index()
    {
        $posts = session('posts');
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $users = ['Ahmed', 'Mohamed', 'Ali'];
        return view('posts.create', compact('users'));
    }

    public function store(Request $request)
    {
        $posts = session('posts');
        $newId = count($posts) + 1;

        $posts[] = [
            'id' => $newId,
            'title' => $request->title,
            'description' => $request->description,
            'posted_by' => $request->posted_by,
            'created_at' => now()->toDateString(),
        ];

        session(['posts' => $posts]);

        return redirect()->route('posts.index');
    }

    public function show($id)
    {
        $post = collect(session('posts'))->firstWhere('id', $id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = collect(session('posts'))->firstWhere('id', $id);
        $users = ['Ahmed', 'Mohamed', 'Ali'];
        return view('posts.edit', compact('post', 'users'));
    }

    public function update(Request $request, $id)
    {
        $posts = session('posts');

        foreach ($posts as &$post) {
            if ($post['id'] == $id) {
                $post['title'] = $request->title;
                $post['description'] = $request->description;
                $post['posted_by'] = $request->posted_by;
                break;
            }
        }

        session(['posts' => $posts]);

        return redirect()->route('posts.index');
    }
}
