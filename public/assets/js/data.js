export const data = [
    {
        title: 'framework',
        css: `
        @font-face {
    font-family: Light;
    src: url("../fonts/Poppins-Light.ttf");
}

@font-face {
    font-family: Regular;
    src: url("../fonts/Poppins-Regular.ttf");
}

@font-face {
    font-family: Medium;
    src: url("../fonts/Poppins-Medium.ttf");
}

@font-face {
    font-family: Bold;
    src: url("../fonts/Poppins-Bold.ttf");
}

:root {
    --bg-color: #ffffff;
    --transbg-color: rgba(255, 255, 255, 0.8);
    --sidebar-color: #F5F6FF; /* subtle indigo wash, nyambung sama primary */
    --sidebar-hover-color: #ECEEFF; /* indigo-tinted hover */
    --text-color: #212529;
    --transtext-color: rgba(33, 37, 41, 0.8);
    --link-color: #494b59;
    --translink-color: rgba(73, 75, 89, 0.15);
    --border-color: #dee2e6;
    --scrollthumb-color: #adb5bd;
    --primary-color: #4f46e5;
    --transprimary-color: rgba(79, 70, 229, 0.08);
    --second-primary-color: #7c3aed;
    --transsecond-primary-color: rgba(124, 58, 237, 0.08);
    --third-primary-color: #2563eb;
    --transthird-primary-color: rgba(37, 99, 235, 0.08);
    --danger-color: #dc2626;
    --transdanger-color: rgba(220, 38, 38, 0.08);
    --success-color: #16a34a;
    --transsuccess-color: rgba(22, 163, 74, 0.08);
    --warning-color: #d97706; /* amber-600, lebih clean dari orange */
    --transwarning-color: rgba(217, 119, 6, 0.08);
    --border: 1px solid var(--border-color);
    --box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.08), 0 1px 2px -1px rgba(0, 0, 0, 0.08);
    -webkit-box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.08), 0 1px 2px -1px rgba(0, 0, 0, 0.08);
    -moz-box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.08), 0 1px 2px -1px rgba(0, 0, 0, 0.08);
    --xxxx: 2.25rem;
    --xxx: 2rem;
    --xx: 1.75rem;
    --x: 1.5rem;
    --l: 1.25rem;
    --m: 1rem;
    --s: .875rem;
    --xs: .675rem;
    --xxs: .475rem;
    --radius-x: .775rem;
    --radius-l: .575rem;
    --radius-m: .375rem;
    --radius-s: .275rem;
    --width-sidebar-expanded: 253px;
    --width-sidebar-collapse: 63px;
    --height-container-header: 63px;
    --ideal-distance-to-header: calc(var(--height-container-header) + var(--m) * 2);
}

body.dark-mode {
    --bg-color: #0F172A;
    --transbg-color: #0F172Acc;
    --sidebar-color: #1E293B;
    --sidebar-hover-color: #334155;
    --text-color: #F1F5F9;
    --transtext-color: #F1F5F980;
    --link-color: #a8aabf;
    --translink-color: rgba(168, 170, 191, 0.15);
    --border-color: #334155;
    --scrollthumb-color: #475569;
    --primary-color: #818CF8;
    --transprimary-color: #818CF826;
    --second-primary-color: #A78BFA;
    --transsecond-primary-color: #A78BFA26;
    --third-primary-color: #60A5FA;
    --transthird-primary-color: #60A5FA26;
    --danger-color: #F87171;
    --transdanger-color: #F8717126;
    --success-color: #34D399;
    --transsuccess-color: #34D39926;
    --warning-color: #FBBF24;
    --transwarning-color: #FBBF2426;
    --border: 1px solid var(--border-color);
    --box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.3);
    -webkit-box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.3);
    -moz-box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.3);
}

::-webkit-scrollbar {
    width: 11px;
}

::-webkit-scrollbar-track {
    background: var(--border-color);
    border-radius: 25px;
}

::-webkit-scrollbar-thumb {
    background-color: var(--scrollthumb-color);
    border-radius: 25px;
}

hr {
    width: 100%;
    border: none;
    border-top: var(--border);
}

* {
    margin: 0;
    padding: 0;
}

html {
    scroll-behavior: smooth;
    font-size: 14px;
}

body {
    font-size: var(--m);
    font-family: Regular, ui-sans-serif;
    color: var(--text-color);
    background-color: var(--bg-color);
    box-sizing: border-box;
}

a {
    text-decoration: none;
    color: var(--text-color);
}

ul,
ol {
    margin-left: var(--m);
}

.box-border {
    box-sizing: border-box;
}

.border-style-default {
    border: var(--border);
}

.padding-top-ideal-distance-to-header {
    padding-top: var(--ideal-distance-to-header) !important;
}

.margin-top-ideal-distance-to-header {
    margin-top: var(--ideal-distance-to-header) !important;
}

.cursor-pointer {
    cursor: pointer;
}`,
        example: false
    },
    {
        title: 'layout',
        css: `
        .sidebar {
    background-color: var(--sidebar-color);
    width: var(--width-sidebar-expanded);
    position: fixed;
    margin: var(--m);
    padding: var(--m);
    border-radius: var(--radius-m);
    box-sizing: border-box;
    height: 97dvh;
    display: grid;
    grid-template-columns: 1fr;
    grid-template-rows: max-content 1fr max-content;
    transition: .3s;
    z-index: 99;
}

.sidebar-header {
    display: flex;
    align-items: center;
    gap: var(--m);
    border-bottom: var(--border);
    padding-bottom: var(--m);
}

.sidebar-header-logo {
    max-width: 33px;
    max-height: 33px;
    min-width: 33px;
    min-height: 33px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: white;
    border-radius: 99px;
}

.sidebar-header-logo-img {
    max-width: 20px;
    max-height: 20px;
    min-width: 20px;
    min-height: 20px;
    object-fit: contain;
}

.sidebar-header-title {
    font-family: Medium, sans-serif;
    font-weight: bold;
}

.sidebar-menu {
    height: 100%;
    overflow-y: auto;
    overflow-x: hidden;
    margin: var(--m) 0;
    box-sizing: border-box;
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--xxs);
    grid-auto-rows: max-content;
}

.sidebar-menu::-webkit-scrollbar {
    width: 7px;
}

.sidebar-menu-item {
    display: flex;
    align-items: center;
    gap: var(--m);
    height: max-content;
    border-radius: var(--radius-m);
    padding: var(--xs) var(--m);
    cursor: pointer;
    box-sizing: border-box;
    border: 1px solid transparent;
}

.sidebar-menu-item:hover,
.sidebar-menu-item.active {
    color: var(--second-primary-color);
    font-family: Medium, sans-serif;
    background-color: var(--transbg-color);
}

.sidebar-menu-item[data-title]::after {
    content: attr(data-title);
    visibility: hidden;
    opacity: 0;
    background-color: var(--bg-color);
    color: var(--text-color);
    border-radius: var(--radius-l);
    padding: var(--x) var(--xxx);
    position: fixed;
    z-index: 999;
    white-space: nowrap;
    font-size: var(--xx);
    left: 50%;
    top: 20dvh;
    transform: translateX(-50%);
    transition: opacity 0.3s, visibility 0.3s;
    box-shadow: var(--box-shadow);
    border: var(--border);
    font-family: Medium, ui-sans-serif;
}

.sidebar-menu-item-svg {
    max-width: var(--l);
    max-height: var(--l);
    fill: var(--scrollthumb-color);
}

.sidebar-menu-item:hover .sidebar-menu-item-svg,
.sidebar-menu-item.active .sidebar-menu-item-svg {
    fill: var(--second-primary-color);
}

.sidebar-menu-accordion {
    border-radius: var(--m);
}

.sidebar-menu-accordion-elements .sidebar-menu-item {
    padding-left: calc(var(--l) * 2 + var(--s));
}

.sidebar-menu-accordion, .sidebar-menu-accordion-elements {
    box-sizing: border-box;
}

.sidebar-menu-accordion[open] {
    background-color: var(--sidebar-hover-color);
}

.sidebar.collapse {
    width: var(--width-sidebar-collapse);
}

.sidebar.collapse .sidebar-header-title,
.sidebar.collapse span {
    display: none;
}

.sidebar.collapse .sidebar-header {
    width: max-content;
}

.sidebar.collapse .sidebar-menu-item {
    padding: var(--xs) 0;
    justify-content: center;
}

.sidebar.collapse .sidebar-menu-item[data-title]:hover::after {
    visibility: visible;
    opacity: 1;
}

/* Sidebar */

/* Container */
.container {
    transition: .3s;
    padding: var(--m) var(--m) var(--m) calc(var(--width-sidebar-expanded) + var(--m) * 2);
    width: 100%;
    max-width: 1920px;
    box-sizing: border-box;
    min-height: 100dvh;
    margin-left: auto;
    margin-right: auto;
}

.container.expanded {
    padding-left: calc(var(--width-sidebar-collapse) + var(--m) * 2);
}

.container-header {
    position: sticky;
    top: var(--m);
    box-sizing: border-box;
    min-height: var(--height-container-header);
    max-height: var(--height-container-header);
    background-color: var(--sidebar-color);
    backdrop-filter: blur(5px);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 var(--m);
    border-radius: var(--radius-m);
}

.container-header-button-switch-theme {
    cursor: pointer;
    color: var(--link-color);
    fill: var(--link-color);
}

.container-header-button-switch-theme:hover {
    text-decoration: underline;
}

.container-header-button-show-sidebar {
    display: none;
}

.container-header-button-show-sidebar {
    background-color: transparent;
    border: none;
    cursor: pointer;
    padding: 0;
}

.container-header-button-show-sidebar svg {
    width: 31px;
    height: 31px;
}

.container-header-button-show-sidebar .line {
    fill: none;
    stroke: var(--text-color);
    stroke-width: 8;
    transition: stroke-dasharray 600ms cubic-bezier(0.4, 0, 0.2, 1),
    stroke-dashoffset 600ms cubic-bezier(0.4, 0, 0.2, 1);
}

.container-header-button-show-sidebar .line1 {
    stroke-dasharray: 60 207;
    stroke-width: 8;
}

.container-header-button-show-sidebar .line2 {
    stroke-dasharray: 60 60;
    stroke-width: 8;
}

.container-header-button-show-sidebar .line3 {
    stroke-dasharray: 60 207;
    stroke-width: 8;
}

.container-header-button-show-sidebar .opened .line1 {
    stroke-dasharray: 90 207;
    stroke-dashoffset: -134;
    stroke-width: 8;
}

.container-header-button-show-sidebar .opened .line2 {
    stroke-dasharray: 1 60;
    stroke-dashoffset: -30;
    stroke-width: 8;
}

.container-header-button-show-sidebar .opened .line3 {
    stroke-dasharray: 90 207;
    stroke-dashoffset: -134;
    stroke-width: 8;
}

.container-header-nav {
    display: flex;
    align-items: center;
    gap: var(--m);
    height: var(--height-container-header);
}

.container-header-nav-item {
    position: relative;
    cursor: pointer;
    display: flex;
    align-items: center;
    height: var(--height-container-header);
}

.container-header-nav-item-text {
    position: relative;
}

.container-header-nav-item-text::before {
    content: "";
    position: absolute;
    width: 0;
    height: 3px;
    bottom: 0;
    left: 50%;
    border-radius: 4px;
    background-color: var(--primary-color);
    transition: width 0.3s ease-in-out, left 0.3s ease-in-out;
    transform: translateX(-50%);
}

.container-header-nav-item:hover .container-header-nav-item-text::before {
    width: 100%;
}

.container-header-nav-item.active .container-header-nav-item-text::before {
    width: 100%;
}

.container-header-nav-items {
    position: relative;
}

.container-header-nav-items-element {
    display: none;
    position: absolute;
    background-color: var(--bg-color);
    box-shadow: var(--box-shadow);
    border-radius: var(--radius-m);
    border: var(--border);
    top: 63px;
    right: 0;
    box-sizing: border-box;
    padding: var(--m);
}

.container-header-nav-items:hover .container-header-nav-items-element {
    display: block;
}

.container-header-nav-items-element .container-header-nav-item {
    height: max-content;
    padding: var(--xxs) 0;
}

.container-content {
    box-sizing: border-box;
    padding: var(--m) 0;
    height: max-content;
    display: grid;
    grid-auto-rows: max-content;
    gap: var(--xx);
}

/* Container */

.bottom-nav {
    display: none;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    height: max-content;
    gap: var(--s);
    font-family: Medium, serif;
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    margin: var(--m);
    padding: var(--xs);
    background-color: var(--bg-color);
    box-shadow: var(--box-shadow);
    border: var(--border);
    border-radius: var(--radius-m);
    z-index: 77;
}

.bottom-nav-item {
    padding: var(--xxs) var(--m);
    background-color: var(--transprimary-color);
    border-radius: var(--radius-s);
    box-sizing: border-box;
}

.bottom-nav-item.active,
.bottom-nav-item:hover {
    background-color: var(--primary-color);
    color: whitesmoke;
}

.bottom-nav-items-elements-modal {
    position: fixed;
    inset: 0;
    background: var(--transtext-color);
    display: none;
    z-index: 99;
}

.bottom-nav-items-elements-content {
    display: grid;
    margin: auto;
    min-width: 77dvw;
    max-width: 77dvw;
    min-height: 77dvw;
    max-height: 77dvw;
    grid-template-columns: 1fr;
    grid-auto-rows: max-content;
    gap: var(--m);
    place-items: center;
    padding: var(--m);
    overflow: auto;
    box-sizing: border-box;
    box-shadow: var(--box-shadow);
    border: var(--border);
    border-radius: var(--radius-m);
    background-color: var(--bg-color);
}

.bottom-nav-items-elements-close{
    background-color: var(--danger-color);
    text-align: end;
    min-width: 22px;
    max-width: 22px;
    min-height: 22px;
    max-height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Medium, sans-serif;
    color: white;
    border-radius: 22px;
    justify-self: end;
}

.bottom-nav-items-elements .bottom-nav-item {
    width: 100%;
}

.bottom-nav-items-check{
    display: none;
}

.bottom-nav-items-check:checked + .bottom-nav-items-elements-modal {
    display: flex;
}

@media screen and (max-width: 800px) {
    .sidebar {
        left: -275px;
    }

    .container-header-nav {
        display: none;
    }

    .container-header-button-show-sidebar {
        display: block;
    }

    .container-header-nav-items-element {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translateX(-50%);
    }

    .sidebar.show {
        left: 0;
    }

    .sidebar + .container {
        padding-left: var(--m);
    }

    .sidebar.show + .container {
        padding-left: calc(var(--width-sidebar-expanded) + var(--m) * 2);
    }

    .sidebar.show + .container.expanded {
        padding-left: calc(var(--width-sidebar-collapse) + var(--m) * 2);
    }

    .bottom-nav {
        display: flex;
    }
}`,
        html: `
        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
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
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-header-logo">
            <img class="sidebar-header-logo-img" alt="logo" src="../../assets/svg/iamra-logo.svg">
        </div>
        <div class="sidebar-header-title">Iamra</div>
    </div>
    <div class="sidebar-menu">
        <a class="sidebar-menu-item active" data-title="Item 1">
            <svg class="sidebar-menu-item-svg">
                <use></use>
            </svg>
            <span>Item 1</span>
        </a>
        <a class="sidebar-menu-item">
            <svg class="sidebar-menu-item-svg">
                <use></use>
            </svg>
            <span>Item 1</span>
        </a>
        <details class="sidebar-menu-accordion">
            <summary class="sidebar-menu-item" data-title="Elements">
                <svg class="sidebar-menu-item-svg">
                    <use href="#dimension"></use>
                </svg>
                <span>Elements</span>
            </summary>
            <div class="sidebar-menu-accordion-elements">
                <a class="sidebar-menu-item">Item 2</a>
                <a class="sidebar-menu-item">Item 3</a>
            </div>
        </details>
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

<main class="container">
    <header class="container-header">
        <div class="container-header-button-switch-theme" onclick="switchTheme()">Dark Mode</div>
        <div class="container-header-nav">
            <a class="container-header-nav-item active">
                <span class="container-header-nav-item-text">Nav 1</span>
            </a>
            <div class="container-header-nav-items">
                <div class="container-header-nav-item">Nav Items</div>
                <div class="container-header-nav-items-element">
                    <a class="container-header-nav-item active">
                        <span class="container-header-nav-item-text">Nav 2</span>
                    </a>
                    <a class="container-header-nav-item">
                        <span class="container-header-nav-item-text">Nav 3</span>
                    </a>
                    <a class="container-header-nav-item">
                        <span class="container-header-nav-item-text">Nav 4</span>
                    </a>
                </div>
            </div>
        </div>
        <div class='container-header-button-show-sidebar' onclick="showMenu()">
            <svg id='get-menu' viewBox="0 0 100 100">
                <path class="line line1"
                      d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058"/>
                <path class="line line2" d="M 20,50 H 80"/>
                <path class="line line3"
                      d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942"/>
            </svg>
        </div>
    </header>
    <section class="container-content">
    </section>
    <footer>

    </footer>
</main>
<script>
    function sidebarMinify() {
        document.getElementsByClassName("sidebar")[0].classList.toggle("collapse")
        document.getElementsByClassName("container")[0].classList.toggle("expanded")
    }
    function switchTheme() {
        document.getElementsByTagName("body")[0].classList.toggle("dark-mode")
    }
    function showMenu() {
        document.getElementsByClassName("sidebar")[0].classList.toggle("show")
        let iconGetMenu = document.getElementById('get-menu');
        iconGetMenu.classList.toggle('opened')
    }
</script>
</body>
</html>`,
        example: false
    },
    {
        title: 'accordion',
        css: `
        .accordion-item {
    display: block;
    padding: var(--m);
    border: var(--border);
    border-radius: var(--radius-s);
    max-width: 85dvw
}

.accordion-item-check {
    display: none;
}

.accordion-item-label {
    display: grid;
    cursor: pointer;
    position: relative;
    transition: all 0.3s ease;
    font-size: var(--m);
    padding-bottom: 0;
    border-bottom: var(--border);
    border-color: transparent;
}

.accordion-item-label-subtitle {
    font-family: Light, ui-sans-serif;
    font-size: var(--s);
}

.accordion-item-check:checked + .accordion-item-label {
    padding-bottom: var(--m);
    border-color: var(--border-color);
    margin-bottom: var(--m);
}

.accordion-content {
    height: max-content;
    max-height: 0;
    overflow: hidden;
    box-sizing: border-box;
    padding-right: var(--xxs);
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.accordion-content::-webkit-scrollbar {
    width: 7px;
}

.accordion-item-check + label span {
    transition: .3s;
}

.accordion-item-check:checked + label + .accordion-content {
    max-height: 300px;
    overflow-y: auto;
}

.accordion-item-check:checked + label span {
    transform: rotate(180deg);
}
`,
        html: `
                <div class="accordion-item">
                    <input type="checkbox" id="accordion-item1" class="accordion-item-check"/>
                    <label for="accordion-item1" class="accordion-item-label">
                        <div class="flex-aic-jcb">
                            <p>What is Lorem Ipsum?</p>
                            <span>▼</span>
                        </div>
                        <div class="accordion-item-label-subtitle">Lorem Ipsum is simply dummy text of the printing and
                            typesetting industry.
                        </div>
                    </label>
                    <div class="accordion-content">
                        <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                            printer took a galley of type and scrambled it to make a type specimen book. It has survived
                            not only five centuries, but also the leap into electronic typesetting, remaining
                            essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets
                            containing Lorem Ipsum passages, and more recently with desktop publishing software like
                            Aldus PageMaker including versions of Lorem Ipsum.</p>
                    </div>
                </div>
                <br />
                <div class="accordion-item">
                    <input type="checkbox" id="accordion-item2" class="accordion-item-check"/>
                    <label for="accordion-item2" class="accordion-item-label">
                        <div class="flex-aic-jcb">
                            <p>What is Lorem Ipsum?</p>
                            <span>▼</span>
                        </div>
                        <div class="accordion-item-label-subtitle">Lorem Ipsum is simply dummy text of the printing and
                            typesetting industry.
                        </div>
                    </label>
                    <div class="accordion-content">
                        <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                            printer took a galley of type and scrambled it to make a type specimen book. It has survived
                            not only five centuries, but also the leap into electronic typesetting, remaining
                            essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets
                            containing Lorem Ipsum passages, and more recently with desktop publishing software like
                            Aldus PageMaker including versions of Lorem Ipsum.</p>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'background',
        css: `
        .bg-primary {
    background-color: var(--primary-color);
}

.bg-trans-primary {
    background-color: var(--transprimary-color);
}

.bg-trans-primary-hover:hover {
    background-color: var(--primary-color);
}

.bg-danger {
    background-color: var(--danger-color);
}

.bg-trans-danger {
    background-color: var(--transdanger-color);
}

.bg-trans-danger-hover:hover {
    background-color: var(--danger-color);
}

.bg-warning {
    background-color: var(--warning-color);
}

.bg-trans-warning {
    background-color: var(--transwarning-color);
}

.bg-trans-warning-hover:hover {
    background-color: var(--warning-color);
}

.bg-success {
    background-color: var(--success-color);
}

.bg-trans-success {
    background-color: var(--transsuccess-color);
}

.bg-trans-success-hover:hover {
    background-color: var(--success-color);
}

.bg-gradient {
    position: fixed;
    inset: 0;
    z-index: -2;
    background-color: var(--bg-color);
    /* add var 2 gradient */
    /* .example {
      --first-gradient-color: var(--transprimary-color);
      --second-gradient-color: var(--transdanger-color);
    } */
    /*background-image: linear-gradient(160deg, var(--first-gradient-color) 0%, var(--second-gradient-color) 100%);*/
}

.fill-text-hover:hover,
.fill-text {
    fill: var(--text-color);
}

.fill-primary-hover:hover,
.fill-primary {
    fill: var(--primary-color);
}

.fill-danger-hover:hover,
.fill-danger {
    fill: var(--danger-color);
}

.fill-warning-hover:hover,
.fill-warning {
    fill: var(--warning-color);
}

.fill-success-hover:hover,
.fill-success {
    fill: var(--success-color);
}`,
        html: `
                <div class="flex-ais-jcs gap-m">
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-primary"></div>
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-warning"></div>
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-success"></div>
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-danger"></div>
                </div>`,
        example: true
    },
    {
        title: 'badge',
        css: `
        .badge,
.badge-close {
    word-break: break-all;
    padding: var(--xs) var(--x);
    font-weight: bolder;
    border-radius: 999px;
    box-sizing: border-box;
    width: max-content;
    max-width: 75dvw;
    height: max-content;
    font-size: var(--s);
}

.badge-small {
    padding: 5px var(--s);
    font-size: var(--xs);
    color: white;
}

.badge-close {
    padding-left: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--s);
    font-weight: bold;
}

.badge-button-close {
    min-width: 23px;
    min-height: 23px;
    max-width: 23px;
    max-height: 23px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: var(--border);
    border-width: 2px;
    border-color: var(--danger-color);
    border-radius: 99px;
    background-color: var(--bg-color);
    cursor: pointer;
    fill: var(--danger-color);
}

.badge-button-close:hover {
    background-color: var(--danger-color);
    color: white;
}

.badge-button-close svg {
    max-width: 9px;
    max-height: 9px;
    fill: var(--danger-color);
}

.badge-button-close:hover svg {
    fill: var(--bg-color);
}

.dark-mode .badge-button-close:hover svg {
    fill: var(--text-color);
}

.badge-primary {
    background-color: var(--transprimary-color);
    color: var(--primary-color);
}

.badge-danger {
    background-color: var(--transdanger-color);
    color: var(--danger-color);
}

.badge-warning {
    background-color: var(--transwarning-color);
    color: var(--warning-color);
}

.badge-success {
    background-color: var(--transsuccess-color);
    color: var(--success-color);
}`,
        html: `
                <div class="flex-ais-jcs gap-m">
                    <div class="badge badge-close badge-primary">
                        <p>Message</p>
                        <div class="badge-button-close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                                <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="badge badge-close badge-warning">
                        <p>Message</p>
                        <div class="badge-button-close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                                <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="badge badge-close badge-success">
                        <p>Message</p>
                        <div class="badge-button-close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                                <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="badge badge-close badge-danger">
                        <p>Message</p>
                        <div class="badge-button-close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                                <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <br />

                <div class="flex-ais-jcs gap-m">
                    <div class="badge badge-small bg-primary">
                        <p>Message</p>
                    </div>
                    <div class="badge badge-small bg-warning">
                        <p>Message</p>
                    </div>
                    <div class="badge badge-small bg-success">
                        <p>Message</p>
                    </div>
                    <div class="badge badge-small bg-danger">
                        <p>Message</p>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'bottom-sheet',
        css: `
        .bottom-sheet {
    position: fixed;
    bottom: -86dvh;
    z-index: 999;
    left: 50%;
    transform: translateX(-50%);
    background-color: var(--bg-color);
    height: 85dvh;
    width: 90dvw;
    border-top: var(--border);
    border-left: var(--border);
    border-right: var(--border);
    border-top-left-radius: var(--radius-m);
    border-top-right-radius: var(--radius-m);
    overflow: hidden;
    box-sizing: border-box;
    transition: .3s ease-in;
}

.bottom-sheet.active {
    bottom: 0;
}

.bottom-sheet-header {
    min-height: 8dvh;
    font-size: var(--l);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: .3s;
}

.bottom-sheet-header:hover {
    background-color: var(--transprimary-color);
    color: var(--primary-color);
    fill: var(--primary-color);
    transform: scale(1.07);
}

.bottom-sheet-content {
    display: grid;
    grid-auto-rows: max-content;
    max-height: 77dvh;
    overflow-x: hidden;
    overflow-y: auto;
    box-sizing: border-box;
    padding: var(--m) 0;
    margin: 0 var(--m);
    border-top: var(--border);
}`,
        html: `
                <div class="button bg-primary" onclick="showBottomSheet()">
                    Trigger
                </div>
                <div class="bottom-sheet">
                    <div class="bottom-sheet-header" onclick="showBottomSheet()">
                        🖱
                    </div>
                    <div class="bottom-sheet-content">
                        <h1>Example</h1>

                    </div>
                </div>`,
        example: true
    },
    {
        title: 'breadcrumb',
        css: `
        .breadcrumb {
    display: flex;
    box-sizing: border-box;
    flex-wrap: wrap;
    align-items: center;
    gap: var(--s) var(--xxs);
    padding: var(--xs);
    font-size: var(--s);
    border-radius: var(--radius-s);
    border: var(--border);
    width: max-content;
    max-width: 85dvw;
    color: var(--link-color);
}

.breadcrumb-item {
    padding: 2px var(--xs);
    border-radius: var(--radius-s);
    color: var(--link-color);
    text-transform: capitalize;
    cursor: pointer;
}

.breadcrumb-item:hover,
.breadcrumb-item.active {
    color: var(--primary-color);
    background-color: var(--transprimary-color);
}

@media screen and (max-width: 800px) {
    .breadcrumb {
        padding: 0;
        background-color: transparent;
        border-radius: unset;
        border: unset;
    }

    .breadcrumb-item {
        background-color: transparent;
        border-radius: unset;
        padding: 0;
    }
}`,
        html: `
                <div class="breadcrumb">
                    <a class="breadcrumb-item active">menu a</a>
                    <span>></span>
                    <a class="breadcrumb-item">menu b</a>
                </div>`,
        example: true
    },
    {
        title: 'button',
        css: `
        .button {
    cursor: pointer;
    border: none;
    outline: none;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--bg-color);
    padding: calc(var(--m) / 2) var(--m);
    height: max-content;
    min-width: 77px;
    width: max-content;
    border-radius: var(--radius-s);
    font-family: Medium, ui-sans-serif;
    font-size: var(--s);
}

.button:disabled {
    opacity: 50%;
}

/* kalo butuh */
.button-clear-style {
    cursor: pointer;
    border: none;
    outline: none;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: transparent;
}

.button[class*=btn] {
    border: var(--border);
    border-width: 1.4px;
}

.button:hover {
    outline-style: solid;
    outline-width: 5px;
}

.button[class*=badge] {
    outline: none;
    scale: unset;
}

.dark-mode .button[class*=bg] {
    color: whitesmoke;
}

.button:hover[class*=badge] {
    color: var(--bg-color);
}

.button.btn-primary {
    color: var(--primary-color);
}

.button:hover.btn-primary {
    border-color: var(--primary-color);
}

.button:hover.bg-primary,
.button:hover.btn-primary {
    outline-color: var(--transprimary-color);
}

.button:hover.badge-primary {
    background-color: var(--primary-color);
}

.button.btn-danger {
    color: var(--danger-color);
}

.button:hover.btn-danger {
    border-color: var(--danger-color);
}

.button:hover.bg-danger,
.button:hover.btn-danger {
    outline-color: var(--transdanger-color);
}

.button:hover.badge-danger {
    background-color: var(--danger-color);
}

.button.btn-warning {
    color: var(--warning-color);
}

.button:hover.btn-warning {
    border-color: var(--warning-color);
}

.button:hover.bg-warning,
.button:hover.btn-warning {
    outline-color: var(--transwarning-color);
}

.button:hover.badge-warning {
    background-color: var(--warning-color);
}

.button.btn-success {
    color: var(--success-color);
}

.button:hover.btn-success {
    border-color: var(--success-color);
}

.button:hover.bg-success,
.button:hover.btn-success {
    outline-color: var(--transsuccess-color);
}

.button:hover.badge-success {
    background-color: var(--success-color);
}`,
        html: `
                <div class="flex-ais-jcs gap-m mt-m">
                    <div class="button btn-primary">Example</div>
                    <a class="button badge-primary text-primary">Example</a>
                    <button class="button bg-primary">Example</button>
                    <button class="button badge-primary rounded text-primary">Example</button>
                </div>
                <br />
                <div class="flex-ais-jcs gap-m mt-m">
                    <div class="button btn-warning">Example</div>
                    <a class="button badge-warning text-warning">Example</a>
                    <button class="button bg-warning">Example</button>
                    <button class="button badge-warning rounded text-warning">Example</button>
                </div>
                <br />
                <div class="flex-ais-jcs gap-m mt-m">
                    <div class="button btn-success">Example</div>
                    <a class="button badge-success text-success">Example</a>
                    <button class="button bg-success">Example</button>
                    <button class="button badge-success rounded text-success">Example</button>
                </div>
                <br />
                <div class="flex-ais-jcs gap-m mt-m">
                    <div class="button btn-danger">Example</div>
                    <a class="button badge-danger text-danger">Example</a>
                    <button class="button bg-danger">Example</button>
                    <button class="button badge-danger rounded text-danger">Example</button>
                </div>`,
        example: true
    },
    {
        title: 'card',
        css: `
        .card-layout {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(325px, 1fr));
    gap: var(--x) var(--l);
    box-sizing: border-box;
}

.card-wrapper {
    box-sizing: border-box;
    box-shadow: var(--box-shadow);
    padding: var(--l);
    border-radius: var(--radius-m);
    display: grid;
    grid-auto-rows: max-content;
    gap: var(--m);
}

.card-wrapper.replace-shadow-with-border {
    box-shadow: unset;
    border: var(--border);
}

.card-wrapper-title {
    font-family: Medium, ui-sans-serif;
    font-size: var(--l);
}

.card-wrapper-date-time {
    font-size: var(--xs);
    font-style: italic;
    font-weight: 100;
    color: var(--link-color);
}

.card-wrapper-actions {
    display: flex;
    align-items: center;
    justify-content: end;
    gap: var(--m);
    width: 100%;
    font-size: var(--s);
    flex-wrap: wrap;
    margin-top: var(--xx);
}

.card-wrapper-actions * {
    cursor: pointer;
}

.card-wrapper-actions :hover {
    text-decoration: underline;
}

@media screen and (max-width: 768px) {
    .card-layout {
        grid-template-columns: 1fr;
    }
}`,
        html: `
                <div class="card-layout max-width-800">
                    <div class="card-wrapper">
                        <div>
                            <div class="card-wrapper-title">Ilham Rahmat Akbar</div>
                            <p>Fullstack Dev</p>
                            <small>Jakarta</small>
                        </div>
                        <div class="card-wrapper-actions">
                            <a class="text-primary">Hire</a>
                            <a class="text-success">Contact</a>
                        </div>
                        <p class="card-wrapper-date-time">5 min ago</p>
                    </div>
                    <div class="card-wrapper replace-shadow-with-border">
                        <div>
                            <div class="card-wrapper-title">Ilham Rahmat Akbar</div>
                            <p>Fullstack Dev</p>
                            <small>Jakarta</small>
                        </div>
                        <div class="card-wrapper-actions">
                            <a class="text-primary">Hire</a>
                            <a class="text-success">Contact</a>
                        </div>
                        <p class="card-wrapper-date-time">5 min ago</p>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'data',
        css: `
        .data {
    padding: var(--xs) var(--m);
    border-radius: var(--radius-m);
    background-color: transparent;
    border: var(--border);
}

.data-key {
    font-family: Light, ui-sans-serif;
    text-transform: capitalize;
    font-size: var(--s);
}

.data-value {
    font-family: Medium, ui-sans-serif;
}`,
        html: `
                <div class="data">
                    <div class="data-key">Name</div>
                    <div class="data-value">Ilham Rahmat Akbar</div>
                </div>
                <br />
                <div class="data">
                    <div class="data-key">Position</div>
                    <div class="data-value">Fullstack</div>
                </div>`,
        example: true
    },
    {
        title: 'dimension',
        data: [
            {
                title: 'gap',
                css: `
                .gap-x {
    gap: var(--x);
}

.gap-l {
    gap: var(--l);
}

.gap-m {
    gap: var(--m);
}

.gap-s {
    gap: var(--s);
}`,
                html: `
                <div class="flex-ais-jcs gap-m">
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-primary"></div>
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-warning"></div>
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-success"></div>
                    <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                         class="bg-danger"></div>
                </div>`,
                example: true
            },
            {
                title: 'height',
                css: `
                .h-max-content {
    height: max-content;
}

.h-full {
    height: 100%;
}

.h-full-dvh {
    min-height: 100dvh;
}`,
                html: `<div class="h-max-content"></div>`,
                example: false
            },
            {
                title: 'svg',
                css: `
                .svg-x {
    max-width: var(--x);
    max-height: var(--x);
}

.svg-l {
    max-width: var(--l);
    max-height: var(--l);
}

.svg-m {
    max-width: var(--m);
    max-height: var(--m);
}

.svg-s {
    max-width: var(--s);
    max-height: var(--s);
}`,
                html: `
                <div class="flex-aic-jcs gap-m">
                    <svg class="svg-s fill-primary" xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                        <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                    </svg>
                    <svg class="svg-m fill-primary" xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                        <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                    </svg>
                    <svg class="svg-l fill-primary" xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                        <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                    </svg>
                    <svg class="svg-x fill-primary" xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                        <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                    </svg>
                </div>`,
                example: true
            },
            {
                title: 'width',
                css: `
                .w-full {
    width: 100%;
}

.w-full-dvw {
    width: 100dvw;
}

.w-max-content {
    width: max-content;
}

.max-width-1000 {
    max-width: 1000px;
    width: 100%;
}

.max-width-900 {
    max-width: 900px;
    width: 100%;
}

.max-width-800 {
    max-width: 800px;
    width: 100%;
}

.max-width-700 {
    max-width: 700px;
    width: 100%;
}

.max-width-600 {
    max-width: 600px;
    width: 100%;
}

.max-width-500 {
    max-width: 500px;
    width: 100%;
}

.max-width-400 {
    max-width: 400px;
    width: 100%;
}

.max-width-300 {
    max-width: 300px;
    width: 100%;
}`,
                html: `<div class="w-full"></div>`,
                example: false
            },
        ]
    },
    {
        title: 'display',
        data: [
            {
                title: 'display',
                css: `
                .display-none {
    display: none;
}

.display-block {
    display: block;
}

.display-grid {
    display: grid;
}`,
                html: `<div class="display-block"></div>`,
                example: false
            },
            {
                title: 'place-content',
                css: `
                .pc-center {
    place-content: center;
}

.ps-center {
    place-self: center;
}

.ps-start {
    place-self: start;
}`,
                html: `<div class="ps-start"></div>`,
                example: false
            },
            {
                title: 'grid',
                css: `
                .grid-start {
    display: grid;
    grid-auto-rows: max-content;
    gap: var(--l);
}

.grid-center {
    display: grid;
    grid-auto-rows: max-content;
    gap: var(--l);
    place-items: center;
}`,
                html: `<div class="grid-start"></div>`,
                example: false
            },
            {
                title: 'flex',
                css: `.flex-ais-jcs {
    display: flex;
    flex-wrap: wrap;
}

.flex-ais-jcc {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.flex-aic-jcc {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
}

.flex-aic-jce {
    display: flex;
    align-items: center;
    justify-content: end;
    flex-wrap: wrap;
}

.flex-aic-jcb {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

.flex-aic-jca {
    display: flex;
    align-items: center;
    justify-content: space-around;
    flex-wrap: wrap;
}

.flex-aic-jcs {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

.flex-nowrap {
    flex-wrap: nowrap;
}`,
                html: `
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>flex-ais-jcs</small>
                    <div class="flex-ais-jcs gap-m">
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-primary"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-warning"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-success"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-danger"></div>
                    </div>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>flex-ais-jcc</small>
                    <div class="flex-ais-jcc gap-m">
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-primary"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-warning"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-success"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-danger"></div>
                    </div>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>flex-aic-jcc</small>
                    <div class="flex-aic-jcc gap-m">
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-primary"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-warning"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-success"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-danger"></div>
                    </div>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>flex-aic-jce</small>
                    <div class="flex-aic-jce gap-m">
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-primary"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-warning"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-success"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-danger"></div>
                    </div>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>flex-aic-jcb</small>
                    <div class="flex-aic-jcb gap-m">
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-primary"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-warning"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-success"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-danger"></div>
                    </div>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>flex-aic-jca</small>
                    <div class="flex-aic-jca gap-m">
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-primary"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-warning"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-success"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-danger"></div>
                    </div>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>flex-aic-jcs</small>
                    <div class="flex-aic-jcs gap-m">
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-primary"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-warning"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-success"></div>
                        <div style="width: var(--xx); height: var(--xx); border-radius: var(--radius-m)"
                             class="bg-danger"></div>
                    </div>
                </div>`,
                example: true
            },
        ]
    },
    {
        title: 'font',
        css: `
        .font-bold {
    font-family: Bold, ui-sans-serif;
}

.font-medium {
    font-family: Medium, ui-sans-serif;
}

.font-regular {
    font-family: Regular, ui-sans-serif;
}

.font-light {
    font-family: Light, ui-sans-serif;
}`,
        html: `
                <div class="font-bold">Font Bold</div>
                <br />
                <div class="font-medium">Font Medium</div>
                <br />
                <div class="font-regular">Font Regular</div>
                <br />
                <div class="font-light">Font Light</div>`,
        example: true
    },
    {
        title: 'form',
        css: `
        fieldset {
    outline: none;
    border: 2px solid var(--text-color);
    border-radius: var(--radius-m);
    box-sizing: border-box;
    width: 100%;
    max-width: 325px;
    height: max-content;
    padding: 0 var(--xxs) 3px var(--xxs);
}

legend {
    margin-left: var(--xxs);
    padding: 0 var(--xxs);
    font-size: var(--s);
    font-family: Medium, ui-sans-serif;
    color: var(--text-color);
}

fieldset input {
    border: none;
    border-radius: var(--radius-m);
    outline: none;
    padding: 1px 0 0 0;
    font-size: var(--m);
}

label {
    text-transform: capitalize;
    font-family: Medium, ui-sans-serif;
}

input,
select,
textarea {
    font-size: var(--m);
    font-family: inherit;
    font-feature-settings: inherit;
    font-variation-settings: inherit;
    width: 100%;
    max-width: 500px;
    cursor: pointer;
    background-color: var(--bg-color);
    color: var(--text-color);
    border: var(--border);
    padding: var(--s);
    outline: none;
    box-sizing: border-box;
    height: max-content;
    border-radius: var(--radius-s);
}

textarea {
    height: 177px;
}

.resize-none {
    resize: none;
}

/*.dark-mode input,*/
/*.dark-mode textarea,*/
/*.dark-mode input:disabled,*/
/*.dark-mode input::-webkit-file-upload-button {*/
/*    background-color: var(--third-bg-color) !important;*/
/*}*/

input::-webkit-file-upload-button {
    cursor: pointer;
    border: 1px solid var(--primary-color);
    outline: none;
    color: var(--primary-color);
    background-color: var(--bg-color);
    padding: 7px var(--xs);
    min-width: 63px;
    border-radius: var(--radius-s);
    transition: .2s;
    font-family: Medium, ui-sans-serif;
    font-size: var(--s);
}

input::-webkit-file-upload-button:hover {
    color: var(--bg-color);
    background-color: var(--primary-color);
}

input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus {
    background-color: var(--bg-color) !important;
}

input[type='date'] {
    cursor: auto;
}

@media screen and (max-width: 800px){
    input[type='date'] {
        cursor: auto;
        max-width: 57dvw;
    }
}

input[type='date']::-webkit-calendar-picker-indicator {
    cursor: pointer;
}

.dark-mode input[type='date']::-webkit-calendar-picker-indicator {
    filter: invert(1);
}

input:disabled {
    background-color: var(--bg-color) !important;
    color: var(--text-color);
}

input::placeholder {
    color: var(--link-color);
    font-style: italic;
}

input.input-clear-style,
select.select-clear-style,
textarea.textarea-clear-style {
    max-width: unset;
    border: unset;
    padding: unset;
    border-radius: unset;
}

.form-like-google {
    position: relative;
}

.form-like-google-label {
    position: absolute;
    left: var(--m);
    top: 50%;
    transform: translateY(-50%);
    color: var(--link-color);
    pointer-events: none;
    transition: all 0.2s ease;
}

.form-like-google-input {
    border-width: 2px;
}

.form-like-google-input:focus,
.form-like-google-input:not(:placeholder-shown) {
    border-color: var(--primary-color);
}

.form-like-google-input:focus + .form-like-google-label,
.form-like-google-input:not(:placeholder-shown) + .form-like-google-label {
    top: 0;
    font-size: var(--s);
    background-color: var(--bg-color);
    color: var(--primary-color);
    padding: 0 4px;
}`,
        html: `
            <div class="display-grid">
                <form class="card-wrapper replace-shadow-with-border">
                    <h3 class="text-center">Login</h3>
                    <fieldset class="ps-center">
                        <legend>Username</legend>
                        <input type="text"/>
                        <p class="text-error-msg">Error</p>
                    </fieldset>
                    <fieldset class="ps-center">
                        <legend>Password</legend>
                        <input type="password"/>
                        <p class="text-error-msg">Error</p>
                    </fieldset>
                    <button type="submit" class="button bg-primary ps-center">Submit</button>
                </form>

                <br/>
                <form class="card-wrapper replace-shadow-with-border">
                    <h3 class="text-center">Register</h3>
                    <div class="max-width-500 display-grid">
                        <label for="username">username</label>
                        <input name="username" type="text" placeholder="input" id="username"/>
                        <p class="text-error-msg">Error</p>
                    </div>
                    <div class="max-width-500 display-grid">
                        <label for="option">option</label>
                        <select name="option" id="option">
                            <option value="a">a</option>
                            <option value="b">b</option>
                            <option value="c">c</option>
                        </select>
                        <p class="text-error-msg">Error</p>
                    </div>
                    <div class="max-width-500 display-grid">
                        <label for="desc">desc</label>
                        <textarea name="desc" id="desc"></textarea>
                        <p class="text-error-msg">Error</p>
                    </div>
                    <div class="max-width-500 display-grid">
                        <label for="files">resume</label>
                        <input name="files" type="file" id="files"/>
                        <p class="text-error-msg">Error</p>
                    </div>
                    <div class="max-width-500 display-grid">
                        <label for="dob">date of birth</label>
                        <input name="dob" type="date" id="dob"/>
                        <p class="text-error-msg">Error</p>
                    </div>
                    <button type="submit" class="button bg-primary ps-center">Submit</button>
                </form>
                <br/>
                <form class="card-wrapper replace-shadow-with-border">
                    <h3 class="text-center">Login like google</h3>
                    <div class="max-width-500 display-grid">
                        <div class="form-like-google">
                            <input class="form-like-google-input" name="email" type="email" placeholder=" "
                                   id="email"/>
                            <label class="form-like-google-label" for="email">Email</label>
                        </div>
                        <p class="text-error-msg">Error</p>
                    </div>
                    <div class="max-width-500 display-grid">
                        <div class="form-like-google">
                            <input class="form-like-google-input" name="password" type="password" placeholder=" "
                                   id="password"/>
                            <label class="form-like-google-label" for="password">Password</label>
                        </div>
                        <p class="text-error-msg">Error</p>
                    </div>
                    <button type="submit" class="button bg-primary ps-center">Submit</button>
                </form>
            </div>`,
        example: true
    },
    {
        title: 'image',
        css: `
        .picture-default {
    width: 111px;
    height: 111px;
    border-radius: var(--radius-s);
    object-fit: cover;
    background-color: whitesmoke;
    border: var(--border);
}

.rounded {
    border-radius: 999px;
}

.object-fit-cover {
    object-fit: cover;
}

.object-fit-contain {
    object-fit: contain;
}`,
        html: `
                <div class="picture-default rounded">
                    <img src="" alt="">
                </div>`,
        example: true
    },
    {
        title: 'loading',
        css: `
        .loading-spinner {
    border: 4px solid transparent;
    border-top: 4px solid var(--primary-color);
    border-radius: 50%;
    background-color: transparent;
    width: var(--x);
    height: var(--x);
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

.loading-bar {
    height: var(--s);
    background-color: rgba(255, 255, 255, 0.2);
    border-radius: 99px;
    overflow: hidden;
    position: relative;
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3);
}

.loading-bar-progress {
    height: 100%;
    background: var(--primary-color);
    width: 0;
    border-radius: 99px;
}

.loading-bar-progress.with-animation-progress {
    animation: fillProgress 11s ease-out forwards;
}

@keyframes fillProgress {
    0% {
        width: 0;
    }
    100% {
        width: 100%;
    }
}

.loading-pulse {
    background: linear-gradient(90deg, var(--border-color), var(--transbg-color) 50%, var(--border-color) 75%);
    background-size: 200% 100%;
    animation: skeleton-loading 2s infinite;
}

@keyframes skeleton-loading {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}`,
        html: `
                <div class="loading-spinner"></div>
                <br />
                <div class="loading-bar max-width-500">
                    <div class="loading-bar-progress with-animation-progress"></div>
                </div>
                <br />
                <div class="loading-pulse" style="width: 111px; height: 111px; border-radius: 12px"></div>`,
        example: true
    },
    {
        title: 'modal',
        css: `
        .modal {
    position: fixed;
    inset: 0;
    display: flex;
    background: var(--transtext-color);
    z-index: 99;
}

.modal.hide {
    display: none;
}

.dark-mode .modal {
    background-color: var(--transbg-color);
}

.modal-box {
    margin: auto;
    width: 75dvw;
    max-height: 90dvh;
    background-color: var(--bg-color);
    box-sizing: border-box;
    border-radius: var(--radius-m);
    padding: var(--xxx);
    display: grid;
    grid-template-rows: max-content 1fr max-content;
    gap: var(--m);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: var(--l);
    margin-bottom: var(--m);
    font-size: var(--l);
    font-family: Medium, ui-sans-serif;
    font-weight: bold;
}

.modal-content {
    display: grid;
    grid-auto-rows: max-content;
    gap: var(--x);
    place-items: start center;
    overflow: auto;
    position: relative;
    padding: var(--x);
    box-sizing: border-box;
}

.modal-footer {
    padding-top: var(--l);
    margin-top: var(--m);
    text-align: center;
    font-size: var(--s);
    color: var(--link-color);
}

@media screen and (max-width: 800px) {
    .modal-box{
        width: 90dvw;
    }
}`,
        html: `
                <div class="button btn-primary" onclick="showModal()">Show</div>
                <div class="modal hide">
                    <div class="modal-box">
                        <div class="modal-header">
                            <p>Title</p>
                            <div class="badge-button-close" onclick="showModal()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                                    <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="modal-content">content</div>
                        <div class="modal-footer">footer</div>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'pagination',
        css: `
        .pagination {
    display: grid;
    font-family: Medium, ui-sans-serif;
    margin-top: var(--x);
    box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;
    padding: var(--s) var(--xxxx);
    border-radius: 999px;
}

.dark-mode .pagination {
    box-shadow: rgba(0, 0, 0, 0.6) 0px 2px 5px -1px,
    rgba(0, 0, 0, 0.8) 0px 1px 3px -1px;
}

.pagination-elements {
    display: flex;
    gap: var(--m);
    align-items: center;
    max-width: 100%;
    overflow: auto;
    padding-bottom: 2px;
}

.pagination-elements::-webkit-scrollbar{
    width: 4px;
    height: 4px;
}

.pagination-item {
    min-width: var(--xx);
    min-height: var(--xx);
    max-width: var(--xx);
    max-height: var(--xx);
    border: var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: var(--s);
    border-radius: var(--radius-s);
    cursor: pointer;
}

.pagination-item:hover,
.pagination-item.active {
    background-color: var(--primary-color);
    color: white;
}

.pagination-per-page {
    display: flex;
    gap: var(--m);
    width: max-content;
    flex-wrap: nowrap;
    white-space: nowrap;
    align-items: center;
    font-size: var(--s);
}

.pagination-per-page select {
    padding: 3px var(--m);
}`,
        html: `
                <div class="flex-aic-jcb gap-x">
                    <div class="pagination">
                        <div class="pagination-elements">
                            <div class="pagination-item"><</div>
                            <div class="pagination-item active">1</div>
                            <div class="pagination-item">2</div>
                            <div class="pagination-item">3</div>
                            <div class="pagination-item">></div>
                        </div>
                    </div>
                    <div class="pagination-per-page">
                        <span>Per Page : </span>
                        <select>
                            <option>5</option>
                            <option>10</option>
                            <option>15</option>
                        </select>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'stepper',
        css: `
        .stepper {
    display: flex;
    align-items: center;
    justify-content: start;
    column-gap: var(--m);
    overflow-x: auto;
    padding-bottom: var(--xxs);
}

.stepper::-webkit-scrollbar {
    height: 7px;
}

.stepper-item {
    display: flex;
    align-items: center;
    column-gap: var(--xxs);
}

.stepper-key {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: var(--xxxx);
    min-height: var(--xxxx);
    max-width: var(--xxxx);
    max-height: var(--xxxx);
    border-radius: 50px;
    background-color: var(--link-color);
    font-size: var(--s);
    font-family: Medium, ui-sans-serif;
    cursor: pointer;
    color: var(--bg-color);
}

.stepper-key.active,
.stepper-key:hover {
    background-color: var(--primary-color);
}

.stepper-value {
    white-space: nowrap;
    font-family: Medium, ui-sans-serif;
}

.stepper-divider {
    height: 1px;
    min-width: 111px;
    background-color: var(--primary-color);
}`,
        html: `
                <div class="display-grid">
                    <div class="stepper">
                        <div class="stepper-item">
                            <div class="stepper-key active">1</div>
                            <div class="stepper-value">Resume</div>
                        </div>
                        <div class="stepper-divider"></div>
                        <div class="stepper-item">
                            <div class="stepper-key">2</div>
                            <div class="stepper-value">Email</div>
                        </div>
                        <div class="stepper-divider"></div>
                        <div class="stepper-item">
                            <div class="stepper-key">3</div>
                            <div class="stepper-value">Salary</div>
                        </div>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'table',
        css: `
        .table-content {
    max-width: 100%;
    overflow: auto;
    font-size: var(--s);
}

.table-content::-webkit-scrollbar {
    width: 9px;
    height: 9px;
}

table {
    width: 100%;
    white-space: nowrap;
    border-collapse: separate;
    border-spacing: 0;
}

th {
    background-color: var(--sidebar-color);
    border-top: var(--border);
    border-bottom: var(--border);
}

th:first-child {
    border-left: var(--border);
    border-top-left-radius: var(--radius-m);
    border-bottom-left-radius: var(--radius-m);
}

th:last-child {
    border-right: var(--border);
    border-top-right-radius: var(--radius-m);
    border-bottom-right-radius: var(--radius-m);
}

th,
td {
    min-height: 31px;
    height: 31px;
    vertical-align: middle;
    padding: var(--xs);
}

tbody tr:hover {
    background-color: var(--sidebar-hover-color);
}

tr:nth-child(even) {
    background-color: var(--sidebar-color);
}

td {
    border: none;
}

td:first-child {
    text-align: center;
}

td:hover {
    background-color: var(--transsecond-primary-color);
}

td.fit {
    hyphens: auto;
    word-break: break-word;
    overflow-wrap: break-word;
    white-space: normal;
    min-width: 175px;
}

td.action {
    display: flex;
    align-items: center;
    justify-content: space-around;
    gap: var(--s);
}

td.action form {
    display: inline-block;
}

td.action a,
td.action button,
td.action div {
    font-size: var(--s);
    text-transform: capitalize;
    font-family: Medium, sans-serif;
}

td.action a,
td.action div {
    cursor: pointer;
}

td.action :hover {
    text-decoration: underline;
}`,
        html: `
                <div class="display-grid">
                    <div class="table-content">
                        <table>
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Title</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>1.</td>
                                <td class="fit">Example</td>
                                <td class="action">
                                    <a class="text-primary">save</a>
                                    <div class="text-success">edit</div>
                                    <form>
                                        <button class="button-clear-style text-warning">delete</button>
                                    </form>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'text',
        css: `
        .text-title {
    text-transform: capitalize;
    font-size: var(--x);
    font-family: Medium, ui-sans-serif;
}

.text-title::first-letter {
    background-color: var(--primary-color);
    color: whitesmoke;
    padding: 2px var(--xxs);
    border-radius: var(--radius-s);
}

.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.text-break {
    word-break: break-all;
    word-wrap: break-word;
}

.text-center {
    text-align: center;
}

.text-primary {
    color: var(--primary-color);
}

.text-danger {
    color: var(--danger-color);
}

.text-warning {
    color: var(--warning-color);
}

.text-success {
    color: var(--success-color);
}

.text-primary-hover:hover {
    color: var(--primary-color);
}

.text-danger-hover:hover {
    color: var(--danger-color);
}

.text-warning-hover:hover {
    color: var(--warning-color);
}

.text-success-hover:hover {
    color: var(--success-color);
}

.text-link {
    color: var(--link-color);
}

.text-white {
    color: white;
}

.text-hover-underline:hover {
    text-decoration: underline;
}

.text-gold {
    color: #BF9B30;
    background: -webkit-linear-gradient(right, #BF9B30, #A67C00, #FFCF40, #FFDC73, #FFBF00, #FFDC73, #FFCF40, #A67C00, #BF9B30);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.text-error-msg {
    font-family: Light, ui-sans-serif;
    font-size: var(--s);
    font-weight: bold;
    color: var(--danger-color);
    margin-top: 2px;
    max-width: 75dvw;
}

.text-underline {
    text-decoration: underline;
}

.text-capitalize {
    text-transform: capitalize;
}`,
        html: `
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>text-primary</small>
                    <p class="text-primary">Text primary</p>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>text-warning</small>
                    <p class="text-warning">Text warning</p>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>text-success</small>
                    <p class="text-success">Text success</p>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>text-danger</small>
                    <p class="text-danger">Text danger</p>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>text-error-msg</small>
                    <p class="text-error-msg">Text error msg</p>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>text-gold</small>
                    <p class="text-gold">Text gold</p>
                </div>
                <div style="margin-bottom: var(--s);" class="card-wrapper max-width-700">
                    <small>text-link</small>
                    <p class="text-link">Text link</p>
                </div>`,
        example: true
    },
    {
        title: 'timeline',
        css: `
        .timeline {
    display: grid;
    grid-auto-rows: max-content;
    grid-template-columns: max-content 1fr;
    column-gap: var(--s);
}

.timeline-key {
    min-width: var(--xxxx);
    min-height: var(--xxxx);
    max-width: var(--xxxx);
    max-height: var(--xxxx);
    color: var(--scrollthumb-color);
    background-color: var(--link-color);
    font-family: Medium, ui-sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: var(--xxxx);
    cursor: pointer;
}

.timeline-key.active,
.timeline-key:hover {
    background-color: var(--primary-color);
    color: white;
}

.timeline-content {
    overflow: auto;
    height: max-content;
    max-height: 300px;
    margin-bottom: var(--m);
}

.timeline-content-title {
    font-family: Medium, ui-sans-serif;
    font-size: var(--l);
}

.timeline-content-time {
    font-family: Light, ui-sans-serif;
    font-size: var(--xs);
}

.timeline-divider {
    min-height: 63px;
    width: 2px;
    margin-left: calc(var(--xxxx) / 2);
    background-color: var(--link-color);
}

.timeline-divider.active {
    background-color: var(--primary-color);
}`,
        html: `
                <div class="timeline">
                    <div>
                        <span class="timeline-key active">1</span>
                        <div class="timeline-divider active"></div>
                    </div>
                    <div class="timeline-content max-width-400">
                        <div class="timeline-content-title">Project Started</div>
                        <div class="timeline-content-desc">The amazing UI showcase project began</div>
                        <div class="timeline-content-time">2 hours ago</div>
                    </div>
                    <div>
                        <span class="timeline-key">2</span>
                        <div class="timeline-divider"></div>
                    </div>
                    <div class="timeline-content max-width-400">
                        <div class="timeline-content-title">Components Added</div>
                        <div class="timeline-content-desc">All major UI components have been implemented</div>
                        <div class="timeline-content-time">1 hours ago</div>
                    </div>
                    <div>
                        <span class="timeline-key">3</span>
                    </div>
                    <div class="timeline-content max-width-400">
                        <div class="timeline-content-title">Deploy to Production</div>
                        <div class="timeline-content-desc">Ready for launch</div>
                        <div class="timeline-content-time">Upcoming</div>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'toast',
        css: `
        .toast {
    position: fixed;
    right: var(--m);
    bottom: 100px;
    z-index: 99;
    width: max-content;
    color: white;
}

.toast > div {
    word-break: break-all;
    padding: var(--s) var(--l);
    border: var(--border);
    border-radius: var(--radius-m);
    display: flex;
    align-items: center;
    gap: var(--m);
    max-width: 75dvw;
    height: max-content;
    box-sizing: border-box;
}

.toast-button-close {
    min-width: 23px;
    min-height: 23px;
    max-width: 23px;
    max-height: 23px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: var(--border);
    border-width: 2px;
    border-color: var(--danger-color);
    border-radius: 99px;
    color: var(--danger-color);
    background-color: var(--bg-color);
    cursor: pointer;
    border: var(--border);
    border-color: transparent;
}

.toast-button-close:hover {
    background-color: var(--danger-color);
    border-color: white;
    color: white;
}

.toast-button-close svg {
    max-width: 8px;
    max-height: 8px;
    fill: var(--danger-color);
}

.toast-button-close:hover svg {
    fill: var(--bg-color);
}`,
        html: `
                <div class="button btn-primary" onclick="showToast()">Click</div>
                <div class='toast display-none'>
                    <div class='bg-primary'>
                        <p>Message</p>
                        <div class='toast-button-close' onclick="showToast()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52" viewBox="0 0 27 27" shape-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd">
                                <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4 2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1 5-1 7 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>`,
        example: true
    },
    {
        title: 'toggle',
        css: `
        .toggle {
    position: relative;
    display: inline-block;
    width: 63px;
    height: 33px;
    border-radius: 33px;
    cursor: pointer;
    transition: .3s;
    border: var(--border);
    box-shadow: rgb(204, 219, 232) 3px 3px 6px 0 inset, rgba(255, 255, 255, 0.5) -3px -3px 6px 1px inset;
}

.toggle:hover {
    transform: scale(1.02);
    border-color: var(--primary-color);
}

.dark-mode .toggle {
    box-shadow: rgba(0, 0, 0, 0.5) 3px 3px 6px 0 inset, rgba(255, 255, 255, 0.1) -3px -3px 6px 1px inset;
}

.toggle-check {
    display: none;
}

.toggle-slider {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: var(--sidebar-color);
    transition: 0.3s ease;
    border-radius: 33px;
    width: 25px;
    height: 25px;
    position: absolute;
    left: 3px;
    top: 50%;
    transform: translateY(-50%);
    border: var(--border);
    box-shadow: rgba(9, 30, 66, 0.25) 0 4px 8px -2px, rgba(9, 30, 66, 0.08) 0 0 0 1px;
}

.toggle-check:checked + .toggle-slider {
    left: 34px;
}

.toggle-status {
    font-size: 16px;
    font-weight: 500;
    min-width: 60px;
}`,
        html: `
                <div class="flex-aic-jcs gap-m">
                    <label class="toggle">
                        <input type="checkbox" class="toggle-check">
                        <span class="toggle-slider"></span>
                    </label>
                    <span class="toggle-status">sample</span>
                </div>`,
        example: true
    },
    {
        title: 'tooltip',
        css: `
        [data-tooltip]:hover::after {
    visibility: visible;
}

[data-tooltip] {
    position: relative
}

[data-tooltip]::after {
    visibility: hidden;
    content: attr(data-tooltip);
    position: absolute;
    z-index: 111;
    background-color: var(--text-color);
    color: var(--bg-color);
    padding: 7px 11px;
    border-radius: 5px;
    bottom: -2.5rem;
    font-size: var(--xs);
    font-family: Medium, ui-sans-serif;
    left: 0
}

@media screen and (max-width: 800px) {
    [data-tooltip]::after {
        bottom: -2.2rem
    }
}`,
        html: `
                <div class="flex-ais-jcs gap-m">
                    <p class="cursor-pointer" data-tooltip="Java">Java</p>
                    <p class="cursor-pointer" data-tooltip="Elixir">Elixir</p>
                </div>`,
        example: true
    }
]
