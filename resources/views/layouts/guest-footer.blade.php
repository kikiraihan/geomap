<div class="md:flex items-center md:justify-between justify-center">
    <div class="w-full mx-auto text-center">
        <div class="text-sm text-gray-400 font-medium py-1">
            Copyright © <span id="datetime"></span>
            <span class="text-white hover-text-accent transition-all">GeoMap</span>
        </div>
    </div>
    <div class="w-full mx-auto text-center">
        <div class="text-sm text-gray-400 font-medium py-1">
            <i class="fas fa-code text-accent"></i>
            Website ini dibangun oleh
            <a href="https://linktr.ee/kikiraihann" class="text-white hover-text-accent transition-all font-semibold">Katili.dev</a>
        </div>
    </div>
</div>
<script>
    var dt = new Date();
    document.getElementById("datetime").innerHTML = dt.getFullYear();
</script>