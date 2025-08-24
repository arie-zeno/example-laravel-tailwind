<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function(){
    return view('home');
});

Route::get('/about', function(){
    return view('about', [ "nama" => "Ari Yono"] );
});

Route::get('/blog', function(){
    return view('blog', [ 
        "artikel" =>[
            [
                "judul" => "Adoption Linux",
                "isi" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Omnis, rem. At porro voluptatum odio aspernatur tempora necessitatibus commodi fugit impedit consequatur. Quis, molestiae minus vero eum dicta aliquid neque ipsum. ",
            ],
            [
                "judul" => "Migration Linux",
                "isi" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Omnis, rem. At porro voluptatum odio aspernatur tempora necessitatibus commodi fugit impedit consequatur. Quis, molestiae minus vero eum dicta aliquid neque ipsum. ",
            ],
        ]
        ] );
});

Route::get('/kontak', function(){
    return view('contact', [ 
        "ig" => "@arii__y",
        "fb" => "arii__y"
        ] );
});
