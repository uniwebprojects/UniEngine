<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* layouts/layout.tpl */
class __TwigTemplate_d7960b7ae86869880671c95b1936ccfa extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'main' => [$this, 'block_main'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html lang=\"";
        // line 2
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("lang", $context)) ? (Twig\Extension\CoreExtension::default(($context["lang"] ?? null), $this->env->getFunction('app')->getCallable()("default_lang"))) : ($this->env->getFunction('app')->getCallable()("default_lang"))), "html", null, true);
        yield "\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "title", [], "any", false, false, false, 6), "html", null, true);
        yield "</title>
    <link rel=\"canonical\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::trim((((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "url", [], "any", true, true, false, 7) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "url", [], "any", false, false, false, 7)))) ? (CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "url", [], "any", false, false, false, 7)) : ((($this->env->getFunction('app')->getCallable()("site_url") . "/") . $this->env->getFunction('app')->getCallable()("default_lang")))), "/"), "html", null, true);
        yield "\" />
    <!-- Bootstrap 5 CSS -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" crossorigin=\"anonymous\">
</head>
<body>

    <!-- Navigasyon Menüsü -->
    <nav class=\"navbar navbar-expand-lg navbar-light bg-light\">
        <div class=\"container-fluid\">
            <a class=\"navbar-brand\" href=\"";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("main"), "html", null, true);
        yield "\">Başlık</a>
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                <ul class=\"navbar-nav ml-auto\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("main", ["lang" => CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 23)]), "html", null, true);
        yield "\">Ana Sayfa</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("about.index", ["lang" => CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 26)]), "html", null, true);
        yield "\">Hakkında</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("register.index", ["lang" => CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 29)]), "html", null, true);
        yield "\">Kayıt Ol</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("contact.index", ["lang" => CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 32)]), "html", null, true);
        yield "\">İletişim</a>
                    </li>
                </ul>
                <ul class=\"navbar-nav ms-auto\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('transurl')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 37), CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "slug", [], "any", false, false, false, 37)), "html", null, true);
        yield "\">Azərbaycan dili</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('transurl')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 40), CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "slug", [], "any", false, false, false, 40)), "html", null, true);
        yield "\">İngilis dili</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    ";
        // line 47
        yield from $this->unwrap()->yieldBlock('main', $context, $blocks);
        // line 49
        yield "
    <!-- Footer -->
    <footer class=\"bg-light py-4 mt-5\">
        <div class=\"container text-center\">
            <p>&copy; 2025 Web Şablonu | Tüm Hakları Saklıdır.</p>
        </div>
    </footer>

</body>
</html>
";
        yield from [];
    }

    // line 47
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_main(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 48
        yield "    ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "layouts/layout.tpl";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  145 => 48,  138 => 47,  123 => 49,  121 => 47,  111 => 40,  105 => 37,  97 => 32,  91 => 29,  85 => 26,  79 => 23,  69 => 16,  57 => 7,  53 => 6,  46 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"{{ lang|default(app('default_lang')) }}\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{{ data.title }}</title>
    <link rel=\"canonical\" href=\"{{ (data.url ?? (app('site_url') ~ '/' ~ app('default_lang')))|trim('/') }}\" />
    <!-- Bootstrap 5 CSS -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" crossorigin=\"anonymous\">
</head>
<body>

    <!-- Navigasyon Menüsü -->
    <nav class=\"navbar navbar-expand-lg navbar-light bg-light\">
        <div class=\"container-fluid\">
            <a class=\"navbar-brand\" href=\"{{ route('main') }}\">Başlık</a>
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                <ul class=\"navbar-nav ml-auto\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"{{ route('main', {'lang': data.lang}) }}\">Ana Sayfa</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ route('about.index', {'lang': data.lang}) }}\">Hakkında</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ route('register.index', {'lang': data.lang}) }}\">Kayıt Ol</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ route('contact.index', {'lang': data.lang}) }}\">İletişim</a>
                    </li>
                </ul>
                <ul class=\"navbar-nav ms-auto\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"{{ transurl(data.lang, data.slug) }}\">Azərbaycan dili</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"{{ transurl(data.lang, data.slug) }}\">İngilis dili</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {% block main %}
    {% endblock %}

    <!-- Footer -->
    <footer class=\"bg-light py-4 mt-5\">
        <div class=\"container text-center\">
            <p>&copy; 2025 Web Şablonu | Tüm Hakları Saklıdır.</p>
        </div>
    </footer>

</body>
</html>
", "layouts/layout.tpl", "D:\\xampp\\htdocs\\mvc\\app\\views\\uniweb\\layouts\\layout.tpl");
    }
}
