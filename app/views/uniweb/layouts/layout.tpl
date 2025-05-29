<!DOCTYPE html>
<html lang="{{ lang|default(app('default_lang')) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ data.title }}</title>
    <link rel="canonical" href="{{ (data.url ?? (app('site_url') ~ '/' ~ app('default_lang')))|trim('/') }}" />
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>

    <!-- Navigasyon Menüsü -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('main') }}">Başlık</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('main', {'lang': data.lang}) }}">Ana Sayfa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about.index', {'lang': data.lang}) }}">Hakkında</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register.index', {'lang': data.lang}) }}">Kayıt Ol</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact.index', {'lang': data.lang}) }}">İletişim</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('main', {'lang': data.lang}) }}">Azərbaycan dili</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('main', {'lang': data.lang}) }}">İngilis dili</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {% block main %}{% endblock %}

    <!-- Footer -->
    <footer class="bg-light py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2025 Web Şablonu | Tüm Hakları Saklıdır.</p>
        </div>
    </footer>

</body>
</html>
