<div class="md:flex items-center md:justify-between justify-center">
    <div class="w-full mx-auto text-center">
        <div class="text-sm text-gray-600 font-semibold py-1">
            Copyright © <span id="datetime"></span> Tailwind Starter Kit by
            <a href="https://www.creative-tim.com/" class="text-gray-600 hover:text-gray-900">Creative Tim</a>.
        </div>
    </div>
    <div class="w-full mx-auto text-center">
        <div class="text-sm text-gray-600 font-semibold py-1">
            <i class="fas fa-code"></i>
            Website ini dibangun oleh
            <a href="https://linktr.ee/kikiraihann" class="text-gray-600 hover:text-gray-900">Katili.dev</a>
        </div>
    </div>
</div>
<script>
    var dt = new Date();
    document.getElementById("datetime").innerHTML = dt.getFullYear();
</script>