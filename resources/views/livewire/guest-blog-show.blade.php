<x-slot name="header">
    @include('layouts.guest-nav',['warna'=>''])
</x-slot>

<x-slot name="footer">
    <div class="pb-6 pt-28">
        @include('layouts.guest-footer')
    </div>
</x-slot>
<x-slot name="metadeskripsi">
    {{ $plain }}
</x-slot>

<x-slot name="stylehalaman">
</x-slot>

<x-slot name="scripthalaman">
</x-slot>

<div>
    {{-- If you look to others for fulfillment, you will never truly be fulfilled. --}}
    
    <div class="relative pt-16 pb-6 flex content-center items-center justify-center" style="min-height: 15vh;">
        <div class="absolute top-0 w-full h-full bg-center bg-cover"
        style='background-image: url("{{asset('/images/landing1.jpeg')}}");'>
        <span id="blackOverlay" class="w-full h-full absolute opacity-75 bg-black"></span>
    </div>
    
    <div class="container relative mx-auto mt-16 mb-24">
        <div class="items-center flex flex-wrap">
            <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                <div class="pr-12">
                    
                </div>
            </div>
        </div>
    </div>
    
    <div class="top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden"
    style="height: 70px; transform: translateZ(0px);">
    <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
        <polygon class="text-white fill-current" points="2560 0 2560 100 0 100"></polygon>
    </svg>
</div>

</div>


<div class="-mt-32 px-5">
    <div class="w-1/2 relative rounded overflow-hidden md:ml-24">
        <img alt="..." src="{{$blog->gambar}}" class="w-full align-middle rounded-t-l ">
    </div>
</div>

<div class="py-4 md:px-28 px-6 min-height">
    

    <div class="mb-3">
        <h1 class="text-3xl font-bold capitalize ">
            {{$blog->title}}
        </h1>
        <span class="text-sm text-gray-500">
            Dibuat {{$blog->created_at->locale('in')->diffForHumans()}} <br>
            Diupdate {{$blog->updated_at->locale('in')->diffForHumans()}}
        </span>
    </div>
    
    <div class="text-justify">
        {!!$blog->text!!}
    </div>
</div>



</div>
