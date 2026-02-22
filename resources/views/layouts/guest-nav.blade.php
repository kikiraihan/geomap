{{-- @props(['propName']) --}}

<nav id="guest-navbar" class="top-0 fixed z-50 w-full flex flex-wrap items-center justify-between px-2 py-3 navbar-expand-lg transition-all duration-300 {{$warna}}">
    <div class="container px-4 mx-auto flex flex-wrap items-center justify-between">
        <div class="w-full relative flex justify-between lg:w-auto lg:static lg:block lg:justify-start">
            
            <a class="text-sm font-bold leading-relaxed inline-block mr-4 py-2 whitespace-no-wrap uppercase text-white" href="{{ route('home') }}">
                <img src="{{ asset('logo-geomap.jpeg') }}" width="120pt" class="rounded-lg"> .web.id
            </a>
            
            <button class="cursor-pointer text-xl leading-none px-3 py-1 border border-solid border-transparent rounded bg-transparent block lg:hidden outline-none focus:outline-none" type="button" onclick="toggleNavbar('example-collapse-navbar')">
                <i class="text-white fas fa-bars"></i>
            </button>
        </div>
        <div class="lg:flex flex-grow items-center bg-white lg:bg-transparent lg:shadow-none hidden" id="example-collapse-navbar">
            <ul class="flex flex-col lg:flex-row list-none lg:ml-auto">
                <li class="flex items-center">
                    <a class="lg:text-white lg:hover:text-gray-300 text-gray-800 px-3 py-4 lg:py-2 flex items-center text-xs uppercase font-bold" href="https://www.instagram.com/geomap_web.id/">
                        <i class="lg:text-gray-300 text-gray-500 fab fa-instagram text-lg leading-lg "></i>
                        <span class="lg:hidden inline-block ml-2">Instagram</span>
                    </a>
                </li>
                {{-- 
                <li class="flex items-center">
                    <a class="lg:text-white lg:hover:text-gray-300 text-gray-800 px-3 py-4 lg:py-2 flex items-center text-xs uppercase font-bold" href="#pablo">
                        <i class="lg:text-gray-300 text-gray-500 fab fa-whatsapp text-lg leading-lg "></i>
                        <span class="lg:hidden inline-block ml-2">Whatsapp</span>
                    </a>
                </li> 
                --}}
                <li class="flex items-center">
                    <a href="{{ route('home') }}" style="transition: all 0.15s ease 0s;" class="bg-white text-gray-800 active:bg-gray-100 text-xs font-bold uppercase px-4 py-2 rounded shadow hover:shadow-md outline-none focus:outline-none lg:mr-1 lg:mb-0 ml-3 mb-3" >
                        Home
                    </a>
                </li>
                <li class="flex items-center">
                    <a href="{{ route('guest.blog') }}" style="transition: all 0.15s ease 0s;" class="bg-white text-gray-800 active:bg-gray-100 text-xs font-bold uppercase px-4 py-2 rounded shadow hover:shadow-md outline-none focus:outline-none lg:mr-1 lg:mb-0 ml-3 mb-3">
                        Blog
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    function toggleNavbar(collapseID) {
        document.getElementById(collapseID).classList.toggle("hidden");
        document.getElementById(collapseID).classList.toggle("block");
    }

    // Add sticky behavior on scroll
    document.addEventListener("DOMContentLoaded", function () {
        const navbar = document.getElementById("guest-navbar");
        const defaultColor = "{{$warna}}";
        
        window.addEventListener("scroll", function () {
            if (window.scrollY > 50) {
                // When scrolled, always ensure it has a dark background and shadow
                navbar.classList.add("bg-primary-dark", "shadow-lg", "py-2");
                navbar.classList.remove("py-3");
            } else {
                // When at top, remove the scrolling styles
                navbar.classList.remove("shadow-lg", "bg-primary-dark", "py-2");
                navbar.classList.add("py-3");
                
                // If it originally had a background color variable applied, re-apply it
                if (defaultColor) {
                    navbar.classList.add(defaultColor);
                }
            }
        });
    });
</script>