<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>База знаний</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">

        <div class="block">
            <h3>Тема</h3>
            @foreach($themes as $themeName => $subthemes)
                <a href="?theme={{ urlencode($themeName) }}&subtheme={{ urlencode($subthemes[0]) }}"
                   class="item {{ $selectedTheme == $themeName ? 'selected' : '' }}">
                    {{ $themeName }}
                </a>
            @endforeach
        </div>

        <div class="block">
            <h3>Подтема</h3>
            @foreach($themes[$selectedTheme] as $subtheme)
                <a href="?theme={{ urlencode($selectedTheme) }}&subtheme={{ urlencode($subtheme) }}"
                   class="item {{ $selectedSubtheme == $subtheme ? 'selected' : '' }}">
                    {{ $subtheme }}
                </a>
            @endforeach
        </div>

        <div class="block">
            <h3>Содержимое</h3>
            <p>{{ $content }}</p>
        </div>
    </div>
</body>
</html>