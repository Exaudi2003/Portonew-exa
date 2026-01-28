<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exaudi Siregar </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="shortcut icon" href="{{ asset('assets/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Ovo&display=swap" rel="stylesheet">
</head>


<body class="font-Outfit leading-8 dark:bg-darkTheme dark:text-white">
    @php
        // Configuration variables
        $site_name = "Exaudi Siregar";
        $site_title = "Frontend Web Developer";
        $site_location = "Indonesia";
        $intro_text = "I am a frontend developer with 2 years of experience, Have an experience at SMK Paskita Global, Nusantech and Aleph labs.";
        $contact_email = "exaudisiregar08.com";
        
        // Navigation menu items
        $nav_items = [
            ['href' => '#top', 'label' => 'Home'],
            ['href' => '#about', 'label' => 'About me'],
            ['href' => '#services', 'label' => 'Services'],
            ['href' => '#work', 'label' => 'My Work'],
            ['href' => '#contact', 'label' => 'Contact me']
        ];
        
        // About section data
        $about_cards = [
            [
                'icon' => 'code-icon.png',
                'icon_dark' => 'code-icon-dark.png',
                'title' => 'Languages',
                'description' => 'HTML, CSS, JavaScript React Js, Next Js'
            ],
            [
                'icon' => 'edu-icon.png',
                'icon_dark' => 'edu-icon-dark.png',
                'title' => 'Education',
                'description' => 'B.Tech in Computer Science'
            ],
            [
                'icon' => 'project-icon.png',
                'icon_dark' => 'project-icon-dark.png',
                'title' => 'Projects',
                'description' => 'Built more than 5 projects'
            ]
        ];
        
        // Tools data
        $tools = [
            ['name' => 'vscode', 'image' => 'vscode.png'],
            ['name' => 'firebase', 'image' => 'firebase.png'],
            ['name' => 'mongodb', 'image' => 'mongodb.png'],
            ['name' => 'figma', 'image' => 'figma.png'],
            ['name' => 'git', 'image' => 'git.png']
        ];
        
        // Portfolio work items
        $portfolio_items = [
            [
                'image' => 'work-1.png',
                'title' => 'Frontend project',
                'category' => 'Web Design'
            ],
            [
                'image' => 'work-2.png',
                'title' => 'Geo based app',
                'category' => 'mobile app'
            ],
            [
                'image' => 'work-3.png',
                'title' => 'Photography site',
                'category' => 'Web Design'
            ],
            [
                'image' => 'work-4.png',
                'title' => 'UI/UX designing',
                'category' => 'UI/UX Design'
            ]
        ];
        
        // Social links
        $social_links = [
            ['name' => 'GitHub', 'url' => '#!'],
            ['name' => 'LinkedIn', 'url' => '#!'],
            ['name' => 'Twitter', 'url' => '#!']
        ];
    @endphp

    <div class="fixed top-0 right-0 w-11/12 -z-10 translate-y-[-80%] dark:hidden">
        <img src="{{ asset('assets/header-bg-color.png') }}" alt="" class="w-full" />
    </div>

    <nav id="navbar" class="w-full fixed px-5 lg:px-8 xl:px-[8%] py-4 flex items-center justify-between z-50">
        <p class="bg-white bg-opacity-50 backdrop-blur-lg shadow-sm dark:bg-darkTheme dark:shadow-white/20 sr-only">
            Hidden</p>
        <a href="#!">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="w-28 cursor-pointer mr-14 dark:hidden" />
            <img src="{{ asset('assets/logo_dark.png') }}" alt="Logo" class="w-28 cursor-pointer mr-14 hidden dark:block" />
        </a>

        <ul id="navLink"
            class="hidden md:flex items-center gap-6 lg:gap-8 rounded-full px-12 py-3 bg-white shadow-sm bg-opacity-50 font-Ovo dark:border dark:border-white/30 dark:bg-transparent ">
            @foreach ($nav_items as $item)
                <li>
                    <a class='hover:text-gray-500 dark:hover:text-gray-300 transition' 
                       href="{{ $item['href'] }}">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-4">
            <button onclick="toggleTheme()">
                <img src="{{ asset('assets/moon_icon.png') }}" alt="" class="w-5 dark:hidden" />
                <img src="{{ asset('assets/sun_icon.png') }}" alt="" class="w-5 hidden dark:block" />
            </button>

            <a href="#contact"
                class="hidden lg:flex items-center gap-3 px-8 py-1.5 border border-gray-300 hover:bg-slate-100/70 dark:hover:bg-darkHover rounded-full ml-4 font-Ovo dark:border-white/30">
                Contact
                <img src="{{ asset('assets/arrow-icon.png') }}" alt="" class="w-3 dark:hidden" />
                <img src="{{ asset('assets/arrow-icon-dark.png') }}" alt="" class="w-3 hidden dark:block" />
            </a>

            <button class="block md:hidden ml-3" onclick="openMenu()">
                <img src="{{ asset('assets/menu-black.png') }}" alt="" class="w-6 dark:hidden" />
                <img src="{{ asset('assets/menu-white.png') }}" alt="" class="w-6 hidden dark:block" />
            </button>

        </div>
        {{-- mobile menu --}}
        <ul id="mobileMenu"
            class="flex md:hidden flex-col gap-4 py-20 px-10 fixed -right-64 top-0 bottom-0 w-64 z-50 h-screen bg-rose-50 transition duration-500 font-Ovo dark:bg-darkHover dark:text-white">

            <div class="absolute right-6 top-6" onclick="closeMenu()">
                <img src="{{ asset('assets/close-black.png') }}" alt="" class="w-5 cursor-pointer dark:hidden" />
                <img src="{{ asset('assets/close-white.png') }}" alt="" class="w-5 cursor-pointer hidden dark:block" />
            </div>

            @foreach ($nav_items as $item)
                <li>
                    <a href="{{ $item['href'] }}" onclick="closeMenu()">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- home section --}}
    <div class="w-11/12 max-w-3xl text-center mx-auto h-screen flex flex-col items-center justify-center gap-4">
        <img src="{{ asset('assets/profile-img.png') }}" alt="" class="rounded-full w-32" />
        <h3 class="flex items-end gap-2 text-xl md:text-2xl mb-3 font-Ovo">
            Hi! I&apos;m {{ $site_name }}
            <img src="{{ asset('assets/hand-icon.png') }}" alt="" class="w-6 mb-1" />
        </h3>
        <h1 class="text-3xl sm:text-6xl lg:text-[66px] font-Ovo">
            {{ strtolower($site_title) }} based in {{ $site_location }}.
        </h1>
        <p class="max-w-2xl mx-auto font-Ovo">{{ $intro_text }}</p>

        <div class="flex flex-col sm:flex-row items-center gap-4 mt-4">
            <a href="#contact"
                class="px-10 py-2.5 border rounded-full bg-gradient-to-r from-[#b820e6] to-[#da7d20] text-white flex items-center gap-2 dark:border-transparent">
                contact me <img src="{{ asset('assets/right-arrow-white.png') }}" alt="" class="w-4" />
            </a>

            <a href="{{ asset('assets/dev-icon.png') }}" download
                class="px-10 py-2.5 rounded-full border border-gray-300 dark:border-white/25 hover:bg-slate-100/70 dark:hover:bg-darkHover flex items-center gap-2 bg-white dark:bg-transparent dark:text-white">
                my resume <img src="{{ asset('assets/download-icon.png') }}" alt="" class="w-4 dark:invert" />
            </a>
        </div>
    </div>

    {{-- about me section --}}
    <div id="about" class="w-full px-[12%] py-10 scroll-mt-20">
        <h4 class="text-center mb-2 text-lg font-Ovo">Introduction</h4>
        <h2 class="text-center text-5xl font-Ovo">About me</h2>
        <div class="flex w-full flex-col lg:flex-row items-center gap-20 my-20">
            <div class="max-w-max mx-auto relative">
                <img src="{{ asset('assets/user-image.png') }}" alt="" class="w-64 sm:w-80 rounded-3xl max-w-none">
                <div
                    class="bg-white w-1/2 aspect-square absolute right-0 bottom-0 rounded-full translate-x-1/4 translate-y-1/3 shadow-[0_4px_55px_rgba(149,0,162,0.15)] flex items-center justify-center">
                    <img src="{{ asset('assets/circular-text.png') }}" alt="" class="w-full animate-spin_slow">
                    <img src="{{ asset('assets/dev-icon.png') }}" alt=""
                        class="w-1/4 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                </div>
            </div>
            <div class="flex-1">
                <p class="mb-10 max-w-2xl font-Ovo">I am an experienced Frontend Developer with over a two year of
                    professional expertise in the field. Throughout my career, I have had the privilege of collaborating
                    with prestigious organizations, contributing to their success and growth.</p>
                <ul class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-2xl">
                    @foreach ($about_cards as $card)
                        <li
                            class="border border-gray-300 dark:border-white/30 rounded-xl p-6 cursor-pointer hover:bg-lightHover hover:-translate-y-1 duration-500 hover:shadow-black dark:hover:shadow-white/80 dark:hover:bg-darkHover/50">
                            <img src="{{ asset('assets/' . $card['icon']) }}" alt="" class="w-7 mt-3 dark:hidden">
                            <img src="{{ asset('assets/' . $card['icon_dark']) }}" alt="" class="w-7 mt-3 hidden dark:block">
                            <h3 class="my-4 font-semibold text-gray-700 dark:text-white">{{ $card['title'] }}</h3>
                            <p class="text-gray-600 text-sm dark:text-white/80">{{ $card['description'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <h4 class="my-6 text-gray-700 font-Ovo dark:text-white/80">Tools i use</h4>
                <ul class="flex items-center gap-3 sm:gap-5">
                    @foreach ($tools as $tool)
                        <li
                            class="flex items-center justify-center w-12 sm:w-14 aspect-square border border-gray-300 dark:border-white/30 rounded-lg cursor-pointer hover:-translate-y-1 duration-500">
                            <img src="{{ asset('assets/' . $tool['image']) }}" alt="{{ $tool['name'] }}" class="w-5 sm:w-7">
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- My Work Section --}}
    <div id="work" class="w-full px-[12%] py-10 scroll-mt-20">
        <h4 class="text-center mb-2 text-lg font-Ovo">My portfolio</h4>
        <h2 class="text-center text-5xl font-Ovo">My latest work</h2>
        <p class="text-center max-w-2xl mx-auto mt-5 mb-12 font-Ovo">Welcome to my web development portfolio! Explore a
            collection of projects showcasing my expertise in front-end development.</p>
        <div class="grid grid-cols-auto my-10 gap-5 dark:text-black">
            @foreach ($portfolio_items as $item)
                <div class="aspect-square bg-no-repeat bg-cover bg-center rounded-lg relative cursor-pointer group"
                    style="background-image: url('{{ asset('assets/' . $item['image']) }}');">
                    <div
                        class="bg-white w-10/12 rounded-md absolute bottom-5 left-1/2 -translate-x-1/2 py-3 px-5 flex items-center justify-between duration-500 group-hover:bottom-7">
                        <div>
                            <h2 class="font-semibold">{{ $item['title'] }}</h2>
                            <p class="text-sm text-gray-700">{{ $item['category'] }}</p>
                        </div>
                        <div
                            class="border rounded-full border-black w-9 aspect-square flex items-center justify-center shadow-[2px_2px_0_#000] group-hover:bg-lime-300 transition">
                            <img src="{{ asset('assets/send-icon.png') }}" alt="" class="w-5">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <a href="#"
            class="w-max flex items-center justify-center gap-2 text-gray-700 border border-gray-300 dark:border-white/25 hover:bg-slate-100/70 dark:hover:bg-darkHover rounded-full py-2 px-8 mx-auto my-20 duration-300 dark:text-white">
            Show more
            <img src="{{ asset('assets/right-arrow-bold.png') }}" alt="" class="w-4 dark:hidden">
            <img src="{{ asset('assets/right-arrow-bold-dark.png') }}" alt="" class="w-4 hidden dark:block">
        </a>
    </div>

   {{-- Contact me section --}}
<div id="contact"
    class="w-full px-[12%] py-10 scroll-mt-20 bg-[url('{{ asset('assets/footer-bg-color.png') }}')] bg-no-repeat bg-[length:90%_auto] bg-center dark:bg-none">

    <h4 class="text-center mb-2 text-lg font-Ovo">Connect with me</h4>
    <h2 class="text-center text-5xl font-Ovo">Get in touch</h2>

    <p class="text-center max-w-2xl mx-auto mt-5 mb-12 font-Ovo">
        I'd love to hear from you! If you have any questions, comments or feedback,
        please use the form below.
    </p>

    <form method="POST" action="{{ route('contact.submit') }}" class="max-w-2xl mx-auto">
        @csrf

        <input type="hidden" name="subject" value="{{ $site_name }} - New Form Submission">

        <div class="grid grid-cols-auto gap-6 mt-10 mb-8">
            <div>
                <input type="text" name="name" placeholder="Enter your name"
                    value="{{ old('name') }}"
                    class="w-full px-3 py-2 border rounded-md outline-none
                    @error('name') border-red-500 @enderror">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <input type="email" name="email" placeholder="Enter your email"
                    value="{{ old('email') }}"
                    class="w-full px-3 py-2 border rounded-md outline-none
                    @error('email') border-red-500 @enderror">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div>
            <textarea name="message" rows="6" placeholder="Enter your message"
                class="w-full px-4 py-2 border rounded-md outline-none
                @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
            @error('message')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit"
            class="py-2 px-8 mt-6 flex items-center gap-2 bg-black text-white rounded-full mx-auto hover:bg-gray-800 duration-300">
            Submit now
            <img src="{{ asset('assets/right-arrow-white.png') }}" alt="" class="w-4">
        </button>

        @if (session('success'))
            <p class="mt-4 text-center text-green-600">
                {{ session('success') }}
            </p>
        @endif
    </form>
</div>


    {{-- Footer --}}
    <div class="mt-20">
        <div class="text-center">
            <a href="#!">
                <img src="{{ asset('assets/logo.png') }}" alt="" class="w-36 mx-auto mb-2 dark:hidden">
                <img src="{{ asset('assets/logo_dark.png') }}" alt="" class="w-36 mx-auto mb-2 hidden dark:block">
            </a>
            <div class="w-max flex items-center gap-2 mx-auto">
                <img src="{{ asset('assets/mail_icon.png') }}" alt="" class="w-5 dark:hidden">
                <img src="{{ asset('assets/mail_icon_dark.png') }}" alt="" class="w-5 hidden dark:block">
                <a href="mailto:{{ $contact_email }}">{{ $contact_email }}</a>
            </div>
        </div>
        <div class="text-center sm:flex items-center justify-between border-t border-gray-400 mx-[10%] mt-12 py-3">
            <p>© {{ date('Y') }} <a href="https://prebuiltui.com/" target="_blank"></a>. All rights reserved. Distributed by <a href="#" target="_blank">Exaudi</a></p> 
            <ul class="flex items-center gap-10 justify-center mt-4 sm:mt-0">
                @foreach ($social_links as $social)
                    <li>
                        <a target="_blank" href="{{ $social['url'] }}">
                            {{ $social['name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>