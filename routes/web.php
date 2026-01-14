<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about', function () {
    return view('about', ['name' => 'CrishabelW', 'title' => 'About']);
});

Route::get('/posts', function () {
    return view('posts', ['title' => 'Blog', 'posts' => [ 
        [
            'id' => 1,
            'slug' => 'judul artikel-1', 
            'title' => 'Judul Artikel 1', 
            'author'=> 'Crishabel Wijaya', 
            'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat labore non nesciunt rem officia minima nemo eos veniam nobis, magnam saepe similique dolorem temporibus ipsum voluptatem. Nobis animi fuga facere!'
        ], 
        [
            'id' => 2, 
            'slug' => 'judul artikel-2',
            'title' => 'Judul Artikel 2', 
            'author'=> 'Crishabel Wijaya', 
            'body' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laudantium, quae ipsam quis possimus tempora eligendi, enim exercitationem animi dignissimos aperiam harum, nam quibusdam rerum mollitia architecto saepe ducimus repellat nobis.'
        ]
    ]]);
});

Route::get('/posts/{slug}', function($slug) {
    $posts = [
                [ 
                    [
                        'id' => 1,
                        'slug' => 'judul artikel-1',
                        'title' => 'Judul Artikel 1', 
                        'author'=> 'Crishabel Wijaya', 
                        'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat labore non nesciunt rem officia minima nemo eos veniam nobis, magnam saepe similique dolorem temporibus ipsum voluptatem. Nobis animi fuga facere!'
                    ], 
                    [
                        'id' => 2,
                        'slug' => 'judul artikel-2',
                        'title' => 'Judul Artikel 2', 
                        'author'=> 'Crishabel Wijaya', 
                        'body' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laudantium, quae ipsam quis possimus tempora eligendi, enim exercitationem animi dignissimos aperiam harum, nam quibusdam rerum mollitia architecto saepe ducimus repellat nobis.'
                    ]
                ]
            ];

            $post = Arr::first($posts, function ($post) use ($slug) { 
                return $post['slug'] == $slug;
            }); 

            return view('post', ['title' => 'Single Post', 'post' => $post]); 
});


Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact']);
});