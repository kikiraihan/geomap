
<x-slot name="header">
    @include('layouts.guest-nav',['warna'=>''])
</x-slot>

<x-slot name="footer">
    <div class=" bg-gray-300 pb-6 pt-28">
        @include('layouts.guest-footer')
    </div>
</x-slot>

<x-slot name="stylehalaman">
    @livewireStyles
</x-slot>

<x-slot name="scripthalaman">
    @livewireScripts
</x-slot>

<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    
    <div class="relative pt-16 pb-6 flex content-center items-center justify-center" style="min-height: 15vh;">
        <div class="absolute top-0 w-full h-full bg-center bg-cover"
        style='background-image: url("{{asset('/images/landing1.jpeg')}}");'>
        <span id="blackOverlay" class="w-full h-full absolute opacity-75 bg-black"></span>
    </div>
    
    <div class="container relative mx-auto mt-16 mb-24">
        <div class="items-center flex flex-wrap">
            <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                <div class="pr-12">
                    <h1 class="text-white font-semibold text-5xl">
                        Blog
                    </h1>
                    <p class="mt-4 text-lg text-gray-300">
                        Sharing Artikel, Proses Pekerjaan, Portofolio dll.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden"
    style="height: 70px; transform: translateZ(0px);">
    <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg"
    preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
    <polygon class="text-gray-300 fill-current" points="2560 0 2560 100 0 100"></polygon>
</svg>
</div>


</div>



<div class="py-4 md:px-28 bg-gray-300">
    <div class="md:grid sm:grid-cols-2 lg:grid-cols-3 gap-4 -mt-20">
        
        <!-- component -->
        @foreach ($blog as $item)
        <a class="cursor-pointer flex justify-center mb-3" href="{{ route('guest.blog.show', ['id'=>$item->id]) }}">
            <div class="relative bg-gray-100 flex flex-col justify-between hover:shadow-xl rounded overflow-hidden transition delay-150 duration-300 ease-in-out">
                
                <img alt="..." src="{{$item->gambar}}" class="w-full align-middle rounded-t-l h-56 object-cover object-center">
                
                <h1 class="px-4 py-1 block text-gray-500 hover:text-gray-600 font-semibold md:text-base lg:text-lg tracking-wide">
                    {{$item->title}}
                </h1>
                {{-- <div class="px-2 py-1 text-sm text-gray-500 font-normal max-h-14 leading-7 block overflow-ellipsis overflow-hidden break-words">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                </div> --}}
                
                <div class="w-full flex justify-between mt-2 px-2 py-1">
                    <p class="text-sm text-gray-400">
                        {{ $item->created_at->locale('in')->diffForHumans() }}
                    </p>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 fill-current text-gray-500 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd" /></svg>
                        <p class="text-gray-500 font-normal text-sm">Admin</p>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
        
    </div>
    
    
    <div class="px-3 py-2">
        {{ $blog->links() }}
    </div>
</div>



</div>
