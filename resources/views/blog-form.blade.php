<x-app-layout>

    <x-slot name="header">
        @include('layouts.navigation')
    </x-slot>

    <x-slot name="footer">
    </x-slot>

    <x-slot name="stylehalaman">
    </x-slot>
    <x-slot name="scripthalaman">
        <script src="//js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
        <script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
    </x-slot>


    <div class="container mx-auto bg-gray-100 mb-28">

        <div class="p-2 mt-5 flex justify-between">
            <div class="text-xl">{{$blog->title}}</div>
            <div class="space-y-2 text-right">
                <div class="text-xs">Dibuat pada {{$blog->created_at->format('D, m Y')}}</div>
                <div class="text-sm">Diupdate {{$blog->created_at->locale('in')->diffForHumans()}}</div>
            </div>
        </div>

        {{-- form --}}
        <form action="{{ route('blog.updateIsi', ['id'=>$blog->id]) }}" method="post">
            @method('PUT')
            @csrf

            <div class="container mx-auto px-2 pb-2 pt-0 mt-2">
                <div class="bg-white rounded shadow-sm">
                    <label class="f-roboto ml-1 text-gray-500 text-sm">Isi blog</label>
                    <textarea name="text" class="w-full">{{$blog->text}}</textarea>
                    <x-error-input :kolom="'text'" />
                </div>
            </div>

            <div class="flex space-x-2 px-2">
                <a href="{{ route('blog') }}" 
                class="shadow p-2 w-full rounded focus:outline-none focus:ring-2 text-center             
                focus:ring-green-300  text-gray-600 bg-gray-200" >Batal</a>
                
                <input class="shadow p-2 w-full rounded focus:outline-none focus:ring-2             
                    focus:ring-green-300  text-white bg-yellow-500
                    cursor-pointer" type="submit" name="submitPass"
                    id="submitPass" value="Update">
            </div>

        </form>


    </div>

</x-app-layout>