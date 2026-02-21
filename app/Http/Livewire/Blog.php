<?php

namespace App\Http\Livewire;

use App\Models\Blog as ModelsBlog;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Blog extends Component
{

    use WithFileUploads;
    use WithPagination;

    protected $listeners=[
        'terkonfirmasiHapusBlog'=>'hapus',
    ];

    public $gambar,$text,$title;
    public $gambarFullLink;

    public $idToUpdate;

    public $search;

    public function mount()
    {
        $this->metode='newBlog';
    }

    public function updatedgambar()
    {
        $this->validate([
            'gambar' => 'image|max:1024',
        ]);
    }

    public function updatedtitle()
    {
        $this->validate([
            'title' => 'string',
        ]);
    }

    public function render()
    {
        $blog=ModelsBlog::where('title', 'like', '%'.$this->search.'%')
            ->orWhere('text', 'like', '%'.$this->search.'%')
            ->orderBy('updated_at','DESC')
            ;

        return view('livewire.blog',[
            'isiTabel'=>$blog->paginate(10),
        ]);
    }

    public function newBlog()
    {
        $this->validate([
            'gambar' => 'image|max:1024|nullable',
            'title' => 'string',
        ]);

        $blog=new ModelsBlog;

        if($this->gambar)//jika tidak null
        {
            // if($blog->getRawOriginal('gambar')) //jika tidak null
            // Storage::disk('gambar')->delete($blog->getRawOriginal('gambar'));

            $gambar=$this->gambar->store(Carbon::now()->format('Y-m-d'), 'gambar');
            $blog->gambar = $gambar;
        }

        $blog->title=$this->title;
        $blog->save();
        $this->reset(['gambar','text','title']);
        $this->emit('swalAdded',1);
    }

    public function hapus($id)
    {
        ModelsBlog::find($id)->delete();
    }

    public function edit($id)
    {
        $blog=ModelsBlog::find($id);
        $this->idToUpdate=$id;
        // dd([$blog->gambar,$blog->getRawOriginal('gambar'),asset('gambar/'.$blog->getRawOriginal('gambar'))]);

        $this->metode="updateBlog";
        $this->gambarFullLink=$blog->gambar;
        // $this->gambar=$blog->gambar;
        $this->title=$blog->title;
    }

    public function updateBlog()
    {
        $this->validate([
            'gambar' => 'image|max:1024|nullable',
            'title' => 'string',
        ]);

        $blog=ModelsBlog::find($this->idToUpdate);

        if($this->gambar)//jika tidak null
        {
            if($blog->getRawOriginal('gambar')) //jika tidak null
            Storage::disk('gambar')->delete($blog->getRawOriginal('gambar'));

            $gambar=$this->gambar->store(Carbon::now()->format('Y-m-d'), 'gambar');
            $blog->gambar = $gambar;
        }

        $blog->title=$this->title;
        $blog->save();
        $this->resetAbisUpdate();
        $this->emit('swalUpdated');
    }

    public function resetAbisUpdate()
    {
        $this->reset(['gambar','text','title','gambarFullLink']);
    }
}
