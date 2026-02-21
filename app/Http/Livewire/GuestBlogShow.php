<?php

namespace App\Http\Livewire;

use App\Models\Blog;
use Livewire\Component;
use \Illuminate\Support\Str;

class GuestBlogShow extends Component
{
    public $idToShow;

    public function mount($id)
    {
        $this->idToShow=$id;
    }

    public function render()
    {
        $blog = Blog::find($this->idToShow);
        $plain = Str::limit(strip_tags($blog->text), 250);

        return view('livewire.guest-blog-show',[
            'blog'=>$blog,
            'plain'=>$plain,
        ])
        ->layout('layouts.guest');
    }
}
