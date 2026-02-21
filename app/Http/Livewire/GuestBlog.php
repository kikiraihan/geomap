<?php

namespace App\Http\Livewire;

use App\Models\Blog;
use Livewire\Component;
use Livewire\WithPagination;

class GuestBlog extends Component
{
    use WithPagination;

    public function render()
    {
        $blog =Blog::orderBy('updated_at',"DESC");

        return view('livewire.guest-blog',[
            'blog'=>$blog->paginate(12),
        ])
        ->layout('layouts.guest');
    }
}
