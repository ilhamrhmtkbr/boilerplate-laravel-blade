<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', config('app.name', 'App'))</title>
    <link rel="icon" type="image/svg+xml" href="/assets/svg/logo.svg">
    <link rel="stylesheet" href="/assets/styles/style.css">
    <link rel="stylesheet" href="/assets/styles/atom-one-dark.min.css">
    <link rel="stylesheet" href="/assets/styles/how-to-use.css">
    <script src="/assets/styles/highlight.min.js"></script>
    <script>hljs.highlightAll();</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

{{-- ── BOTTOM NAVIGATION ─────────────────────────────── --}}
<nav class="bottom-nav">
    <a class="bottom-nav-item active">Nav 1</a>
    <a class="bottom-nav-item">Nav 2</a>
    <div class="bottom-nav-items">
        <label class="bottom-nav-item" for="bottom-nav-items-check-1">Nav Items</label>
        <input type="checkbox" class="bottom-nav-items-check" id="bottom-nav-items-check-1">
        <div class="bottom-nav-items-elements-modal">
            <div class="bottom-nav-items-elements-content">
                <label class="bottom-nav-items-elements-close" for="bottom-nav-items-check-1">&Cross;</label>
                <a class="bottom-nav-item active">Nav 3</a>
                <a class="bottom-nav-item">Nav 4</a>
                <a class="bottom-nav-item">Nav 5</a>
            </div>
        </div>
    </div>
</nav>

{{-- ── SIDEBAR ─────────────────────────────────────── --}}
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-header-logo">
            <img class="sidebar-header-logo-img"
                 alt="{{ config('app.name', 'App') }}"
                 src="{{ asset('assets/svg/logo.svg') }}">
        </div>
        <div class="sidebar-header-title">{{ config('app.name', 'App') }}</div>
    </div>

    <div class="sidebar-menu">

    </div>

    <div class="sidebar-button-hide sidebar-menu-item" onclick="sidebarMinify()">
        <svg class="sidebar-menu-item-svg" xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52"
             viewBox="0 0 20 20" shape-rendering="geometricPrecision" image-rendering="optimizeQuality"
             fill-rule="evenodd">
            <path d="M10 0h9s1 1 1 2v17l-1 1h-9l-1-1V2c0-1 1-2 1-2zm8 14v2 1h-1l-2-1v-1l2-1c0-1 0-1 1-1v1z"/>
            <rect width="7.211" height="20.232" rx="2" ry="4"/>
        </svg>
        <span>Hide</span>
    </div>
</aside>

{{-- ── MAIN CONTAINER ──────────────────────────────── --}}
<main class="container">
    <header class="container-header">
        <div class="container-header-button-switch-theme" onclick="switchTheme()">Dark Mode</div>

        <div class="container-header-nav">
            @yield('header-nav')
        </div>

        <div class="container-header-button-show-sidebar" onclick="showMenu()">
            <svg id="get-menu" viewBox="0 0 100 100">
                <path class="line line1"
                      d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352
                         94.532987,66.711331 94.543142,77.980673 90.966081,81.670246
                         85.259173,81.668997 79.552261,81.667751 75.000211,74.999942
                         75.000211,74.999942 L 25.000021,25.000058"/>
                <path class="line line2" d="M 20,50 H 80"/>
                <path class="line line3"
                      d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648
                         94.532987,33.288669 94.543142,22.019327 90.966081,18.329754
                         85.259173,18.331003 79.552261,18.332249 75.000211,25.000058
                         75.000211,25.000058 L 25.000021,74.999942"/>
            </svg>
        </div>
    </header>

    <section class="container-content">

    </section>

    <footer>
        @yield('footer')
    </footer>
</main>

<script>
    function sidebarMinify() {
        document.querySelector('.sidebar').classList.toggle('collapse');
        document.querySelector('.container').classList.toggle('expanded');
    }
    function switchTheme() {
        document.body.classList.toggle('dark-mode');
    }
    function showMenu() {
        document.querySelector('.sidebar').classList.toggle('show');
        document.getElementById('get-menu').classList.toggle('opened');
    }
</script>
@stack('scripts')
<script type="module" src="/assets/js/setup-content.js"> </script>
<script type="module" src="/assets/js/setup-sidebar.js"> </script>
</body>
</html>
