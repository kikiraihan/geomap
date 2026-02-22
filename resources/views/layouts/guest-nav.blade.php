{{-- @props(['propName']) --}}

<nav id="guest-navbar" class="top-0 fixed z-50 w-full flex flex-wrap items-center justify-between px-2 py-2 navbar-expand-lg transition-all duration-300 {{$warna}}" style="max-width:100vw;">
    <div class="container px-4 mx-auto flex flex-wrap items-center justify-between w-full">
        <div class="w-full relative flex justify-between items-center lg:w-auto lg:static lg:block lg:justify-start overflow-hidden">
            
            <a id="nav-logo-link" class="text-sm font-bold leading-relaxed inline-flex flex-col items-end mr-4 py-2 whitespace-no-wrap uppercase text-white transition-all duration-300" href="{{ route('home') }}">
                <img id="nav-logo" src="{{ asset('logo-geomap.jpeg') }}" style="width: 70pt;" class="rounded-lg transition-all duration-300 block sm:w-24 lg:w-auto" id="nav-logo"> 
                <span id="nav-text" class="transition-all duration-300 overflow-hidden max-w-[100px] opacity-100 text-[10px] tracking-widest mt-0.5">.web.id</span>
            </a>
            
            <button class="cursor-pointer text-xl leading-none px-3 py-1 border border-solid border-transparent rounded bg-transparent flex-shrink-0 block lg:hidden outline-none focus:outline-none" type="button" onclick="toggleNavbar('example-collapse-navbar')">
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
                <li class="flex items-center">
                    <a href="{{ route('home') }}" style="transition: all 0.15s ease 0s;" class="bg-white text-gray-800 active:bg-gray-100 text-xs font-bold uppercase px-4 py-2 rounded shadow hover:shadow-md outline-none focus:outline-none lg:mr-1 lg:mb-0 ml-3 mb-3">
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

    document.addEventListener("DOMContentLoaded", function () {
        const navbar = document.getElementById("guest-navbar");
        const navLogoLink = document.getElementById("nav-logo-link");
        const navLogo = document.getElementById("nav-logo");
        const navText = document.getElementById("nav-text");
        const defaultColor = "{{$warna}}";
        
        window.addEventListener("scroll", function () {
            if (window.scrollY > 50) {
                // --- Compact mode ---
                navbar.classList.add("bg-primary-dark", "shadow-sm");
                navbar.classList.remove("py-2");
                navbar.style.paddingTop = "4px";
                navbar.style.paddingBottom = "4px";

                // Shrink logo
                navLogo.style.width = window.innerWidth < 640 ? "55pt" : "80pt";
                
                // Switch from stacked (flex-col) to inline (flex-row) so logo + nav items are vertically centered
                navLogoLink.classList.remove("flex-col", "items-end", "py-2");
                navLogoLink.classList.add("flex-row", "items-center", "py-0");

                // Hide .web.id text
                navText.style.maxWidth = "0";
                navText.style.opacity = "0";
                navText.style.overflow = "hidden";
                navText.style.marginTop = "0";
                navText.style.marginLeft = "0";
            } else {
                // --- Normal mode ---
                navbar.classList.remove("shadow-sm", "bg-primary-dark");
                navbar.classList.add("py-2");
                navbar.style.paddingTop = "";
                navbar.style.paddingBottom = "";

                // Restore logo
                navLogo.style.width = window.innerWidth < 640 ? "70pt" : "120pt";

                // Switch back to stacked (flex-col) layout
                navLogoLink.classList.remove("flex-row", "items-center", "py-0");
                navLogoLink.classList.add("flex-col", "items-end", "py-2");

                // Show .web.id text
                navText.style.maxWidth = "100px";
                navText.style.opacity = "1";
                navText.style.overflow = "visible";
                navText.style.marginTop = "0.125rem";
                navText.style.marginLeft = "";
                
                if (defaultColor) {
                    navbar.classList.add(defaultColor);
                }
            }
        });
    });
</script>