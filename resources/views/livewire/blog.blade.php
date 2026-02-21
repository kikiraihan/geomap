<x-slot name="header">
    @include('layouts.navigation')
</x-slot>

<x-slot name="footer">
</x-slot>

<x-slot name="stylehalaman">
    @livewireStyles
</x-slot>
<x-slot name="scripthalaman">
    @livewireScripts
    @include('layouts.scriptsweetalert')
</x-slot>

<div>

    <div id="atas" class="container mx-auto bg-gray-100 mb-28">

        <div class="flex justify-between items-center mt-6">
            <div class="f-playfair font-bold text-2xl capitalize">
                Data Blog
                <x-loading-spin wire:loading  class="text-blue-500"/>
            </div>
        </div>

        {{-- form --}}
        <form wire:submit.prevent="{{$metode}}">
    
            <div class="container mx-auto grid grid-cols-2 gap-2 mt-8">
    
                <div>
                    <div>
                        <label class="f-roboto ml-1 text-gray-500 text-sm">Judul</label>
                        <x-input-standar wire:model.lazy="title" id="title" type="text" placeholder="..." />
                        <x-error-input :kolom="'title'"/>
                    </div>
        
                    <div>
                        <label class="f-roboto ml-1 text-gray-500 text-sm">Gambar</label>
                        
                        {{-- <x-organism.upload-gambar wire:model.lazy="gambar" :fotoLama="asset($gambarNoRaw)"/> --}}

                        <br>
                        <div class="grid grid-cols-2 gap-2">
                            @if ($gambarFullLink)
                                <div>
                                    <label class="f-roboto ml-1 text-gray-500 text-sm">Lama</label>
                                    <img src="{{$gambarFullLink}}">
                                </div>
                            @endif
                            @if ($gambar)
                                <div>
                                    <label class="f-roboto ml-1 text-gray-500 text-sm">Baru</label>
                                    <img src="{{ $gambar->temporaryUrl() }}">
                                </div>
                            @endif
                        </div>

                        <input type="file" wire:model="gambar">
                        <x-error-input :kolom="'gambar'" />
                    </div>
                </div>
    
    
                
            </div>
    
            <x-loading-spin wire:loading wire:target="{{$metode}}"  class="text-blue-300"/>
            <div class="mt-3 w-1/2" wire:loading.remove wire:target="{{$metode}}">
                @if ($metode=="newBlog")
                <input class="shadow p-2 w-full rounded focus:outline-none focus:ring-2             
                focus:ring-green-300  text-white bg-green-500
                cursor-pointer" type="submit" name="submitPass"
                id="submitPass" value="Tambah">
                @else
                <div class="flex space-x-2">
                    <button wire:click="resetAbisUpdate" type="button" class="shadow p-2 w-full rounded focus:outline-none focus:ring-2             
                    focus:ring-green-300  text-gray-600 bg-gray-200" >Batal</button>
                    
                    <input class="shadow p-2 w-full rounded focus:outline-none focus:ring-2             
                        focus:ring-green-300  text-white bg-yellow-500
                        cursor-pointer" type="submit" name="submitPass"
                        id="submitPass" value="Update">
                </div>
                @endif
            </div>
    
        </form>
    
        <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
    
            <div class="grid grid-cols-4 items-center">
                <div class="flex p-2 space-x-1 col-span-3">
                    <button class="w-auto flex justify-end items-center text-blue-500 p-2 hover:text-blue-400">
                        <i class="material-icons">search</i>
                    </button>
                    <x-input-standar placeholder="Search" type="text" wire:model.debounce.500="search" id="search" class="w-full rounded p-2" />
                </div>
            </div>
            
    
            <table class="min-w-max w-full table-auto">
                
                @if ($isiTabel->isNotEmpty())
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">No</th>
                        <th class="py-3 px-6 text-left">Title</th>
                        <th class="py-3 px-6 text-right">Date</th>
                        <th class="py-3 px-6 text-center">Image</th>
                        <th class="py-3 px-6 text-center">Text</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                @else
                <div class="text-center p-4">
                    kosong
                </div>
                @endif
    
                <tbody class="text-gray-600 text-sm font-light">
    
                    @foreach ($isiTabel as $item)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left whitespace-nowrap">
                            <span class="font-medium">
                                {{ $loop->iteration + $isiTabel->firstItem() - 1 }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-left whitespace-nowrap">
                            <div class="font-medium w-96 truncate">
                                {{$item->title}}
                                {{-- <sup>id : {{$item->id}}</sup> --}}
                            </div>
                        </td>
                        <td class="py-3 px-6 text-right space-y-1">
                            <div>
                                <sup>Dibuat :</sup> {{$item->created_at->format('d M Y, h:i A')}}
                            </div>
                            <div>
                                Diupdate : {{$item->updated_at->locale('in')->diffForHumans()}}
                            </div>
                        </td>
                        <td class="py-3 px-6 text-center whitespace-nowrap">
                            @if ($item->getRawOriginal('gambar'))
                                ada
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center whitespace-nowrap">
                            @if ($item->text)
                                ada
                            @else
                                -
                            @endif
                        </td>
    
                        
                        <td class="py-3 px-6 text-center">
                            <div class="flex item-center justify-center space-x-7">
                                <x-molecul.dropdown-tabel :title="'Opsi'">
                                    <x-molecul.dropdown-tabel-item class="cursor-pointer" href="{{ route('blog.input', ['id'=>$item->id]) }}">
                                        <div class="flex items-center space-x-2">
                                            <span class="material-icons">
                                                password
                                            </span>
                                            <span>Isi teks</span>
                                        </div>
                                    </x-molecul.dropdown-tabel-item>

                                    <x-molecul.dropdown-tabel-item class="cursor-pointer" wire:click="edit({{$item->id}})">
                                        <div class="flex items-center space-x-2 text-yellow-300">
                                            <span class="material-icons">
                                                edit
                                            </span>
                                            <span>Update</span>
                                        </div>
                                    </x-molecul.dropdown-tabel-item>

                                    <x-molecul.dropdown-tabel-item class="cursor-pointer" 
                                        wire:click="$emit('swalToDeleted','terkonfirmasiHapusBlog',{{$item->id}})">
                                        <div class="flex items-center space-x-2 text-red-500">
                                            <span class="material-icons">
                                                delete
                                            </span>
                                            <span>Hapus</span>
                                        </div>
                                    </x-molecul.dropdown-tabel-item>
                                </x-molecul.dropdown-tabel>

                            </div>
                        </td>
                    </tr>
                    @endforeach
    
    
                </tbody>
            </table>
    
            <div class="px-3 py-2">
                {{ $isiTabel->links() }}
            </div>
    
        </div>
    
    
    
    </div>

</div>
