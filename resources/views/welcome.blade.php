<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <title>Language Switcher Example</title>
</head>

<body>
    <x-language-switcher />
    <div style="margin-top:2em; font-size:1.5em;">
        {{ __('messages.hello') }}
    </div>
</body>

</html>

@if (Route::has('register'))
    <a href="{{ route('register') }}"
        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
        Register
    </a>
@endif
</nav>
</header>

</main>
</div>

@if (Route::has('login'))
    <div class="h-14.5 hidden lg:block"></div>
@endif
</body>

</html>
