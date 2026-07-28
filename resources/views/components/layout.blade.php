<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}" >
    <meta name="viewport" content="width=device-width">
    <meta name="google-site-verification" content="Vex4LT6wZ2WxZfu7spjRFr25GmVAoB3fNzCyxh-KZzU" />
    <link rel="icon" type="image/png" href="images/favicon.png">
    {{ $meta }}
</head>
<body>
    <div class="wrapper">
        <header>
            <div class="block">
                <div class="logo"><a href="{{ route('main') }}"><img alt="" src="images/favicon.png"></a></div>
                <div class="sitename">travel-notes-by</div>
            </div>
            <nav>
                <div class="nav">
                    <div><a href="{{ route('main') }}">ГЛАВНАЯ</a></div>
                    <div class="dropdown">
                        <button class="dropbtn">ЗАПИСКИ ▼</button>
                        <div id="myDropdown" class="dropdown-content">
                            <a href="{{ route('brest') }}">БРЕСТ 2021</a>
                            <a href="{{ route('lida') }}">ЛИДА 2022</a>
                            <a href="{{ route('baranovichi') }}">БАРАНОВИЧИ 2022</a>
                            <a href="{{ route('grodno') }}">ГРОДНО 2022</a>
    						<a href="{{ route('brest-second') }}">БРЕСТ весна 2022</a>
    						<a href="{{ route('brest-third') }}">БРЕСТ лето 2022</a>
    						<a href="{{ route('vitebsk') }}">ВИТЕБСК лето 2022</a>
    						<a href="{{ route('nesvizh') }}">НЕСВИЖ осень 2022 год</a>
    						<a href="{{ route('grodno-second') }}">ГРОДНО зима 2023 год</a>
    						<a href="{{ route('mogilev') }}">МОГИЛЕВ весна 2023 год</a>
    						<a href="{{ route('zaslavl') }}">ЗАСЛАВЛЬ весна 2023 год</a>
   	 						<a href="{{ route('stankovo') }}">СТАНЬКОВО весна 2023 год</a>
    						<a href="{{ route('dzerzhinsk') }}">ДЗЕРЖИНСК весна 2023 год</a>
    						<a href="{{ route('grodno-third') }}">ГРОДНО лето 2023 год</a>
    						<a href="{{ route('brest-fourth') }}">БРЕСТ лето 2023 год</a>
    						<a href="{{ route('brest-fifth') }}">БРЕСТ январь 2024 год</a>
    						<a href="{{ route('grodno-fourth') }}">ГРОДНО март 2024 год</a>
    						<a href="{{ route('brest-sixth') }}">БРЕСТ апрель 2024 год</a>
    						<a href="{{ route('brest-seventh') }}">БРЕСТ сентябрь 2024 год</a>
    						<a href="{{ route('murovanka') }}">МУРОВАНКА январь 2025 год</a>
    						<a href="{{ route('mir') }}">МИР январь 2025 год</a>
    						<a href="{{ route('blon') }}">БЛОНЬ март 2025 год</a>
    						<a href="{{ route('borisov') }}">БОРИСОВ март 2025 год</a>
    						<a href="{{ route('bobruisk') }}">БОБРУЙСК апрель 2025 год</a>
    						<a href="{{ route('gomel') }}">ГОМЕЛЬ апрель 2025 год</a>
    						<a href="{{ route('chernavicy') }}">ЧЕРНАВЧИЦЫ июнь 2025 год</a>
    						<a href="{{ route('kamenec') }}">КАМЕНЕЦ июнь 2025 год</a>
    						<a href="{{ route('polock') }}">ПОЛОЦК июль 2025 год</a>
    						<a href="{{ route('khatyn') }}">ХАТЫНЬ июль 2025 год</a>
    						<a href="{{ route('logoysk') }}">ЛОГОЙСК июль 2025 год</a>
    						<a href="{{ route('borisov-two') }}">БОРИСОВ июль 2025 год</a>
    						<a href="{{ route('nanosy') }}">НАНОСЫ август 2025 год</a>
    						<a href="{{ route('orsha') }}">ОРША сентябрь 2025 год</a>
    						<a href="{{ route('brest-eighth') }}">БРЕСТ ноябрь 2025 год</a>
    						<a href="{{ route('dukora') }}">ДУКОРА март 2026 год</a>
                        </div>
                    </div>
                    <div><a href="http://lemaxdeveloper.su">О НАС</a></div>
                </div>
            </nav>
        </header>
        {{ $slot }}
        <footer>
            <div class="copyright">
                <p><span><a href="http://lemaxdeveloper.su">lemaxdeveloper</a></span> © 2023-@php echo date('Y'); @endphp</p>
            </div>
        </footer>
    </div>
    <script src="{{ asset('/js/script.js') }}?v={{ time() }}"></script>
</body>

</html>



