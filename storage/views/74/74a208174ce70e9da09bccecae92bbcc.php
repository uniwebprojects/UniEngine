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

/* admin/login.tpl */
class __TwigTemplate_d60a685354701bd7d55cb5875692c4ee extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html lang=\"tr\">
<head>
  <meta charset=\"UTF-8\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <title>Admin Panel Girişi</title>
  
  <!-- Bootstrap 5 CSS CDN -->
  <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
  
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .admin-form {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      border-radius: 10px;
      background-color: #fff;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <div class=\"admin-form\">
    <h3 class=\"text-center mb-4\">Admin Panel Girişi</h3>
    <form id=\"adminLoginForm\" method=\"POST\" action=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("admin.login"), "html", null, true);
        yield "\">

      ";
        // line 32
        $context["error"] = $this->env->getFunction('session')->getCallable()("error");
        // line 33
        yield "      ";
        if ((($tmp = ($context["error"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 34
            yield "          <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["error"] ?? null), "html", null, true);
            yield "</div>
      ";
        }
        // line 36
        yield "

      <div class=\"mb-3\">
        <label for=\"username\" class=\"form-label\">Kullanıcı Adı</label>
        <input type=\"text\" class=\"form-control\" name=\"username\">
      </div>

      <div class=\"mb-3\">
        <label for=\"password\" class=\"form-label\">Şifre</label>
        <input type=\"password\" class=\"form-control\" name=\"password\">
      </div>

      <div class=\"mb-3\">
        <label for=\"role\" class=\"form-label\">Yetki Seviyesi</label>
        <select class=\"form-select\" id=\"role\">
          <option>Yönetici</option>
          <option>Editor</option>
          <option>Gözlemci</option>
        </select>
      </div>

      <div class=\"form-check mb-3\">
        <input class=\"form-check-input\" type=\"checkbox\" id=\"rememberMe\">
        <label class=\"form-check-label\" for=\"rememberMe\">Beni Hatırla</label>
      </div>

      <div class=\"d-grid gap-2\">
        <button type=\"submit\" class=\"btn btn-primary\">Giriş Yap</button>
        <button type=\"reset\" class=\"btn btn-outline-secondary\">Temizle</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap 5 JS CDN (Popper dahil) -->
  <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>

</body>
</html>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/login.tpl";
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
        return array (  89 => 36,  83 => 34,  80 => 33,  78 => 32,  73 => 30,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"tr\">
<head>
  <meta charset=\"UTF-8\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <title>Admin Panel Girişi</title>
  
  <!-- Bootstrap 5 CSS CDN -->
  <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
  
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .admin-form {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      border-radius: 10px;
      background-color: #fff;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <div class=\"admin-form\">
    <h3 class=\"text-center mb-4\">Admin Panel Girişi</h3>
    <form id=\"adminLoginForm\" method=\"POST\" action=\"{{ route('admin.login') }}\">

      {% set error = session('error') %}
      {% if error %}
          <div class=\"alert bg-danger text-light\">{{ error }}</div>
      {% endif %}


      <div class=\"mb-3\">
        <label for=\"username\" class=\"form-label\">Kullanıcı Adı</label>
        <input type=\"text\" class=\"form-control\" name=\"username\">
      </div>

      <div class=\"mb-3\">
        <label for=\"password\" class=\"form-label\">Şifre</label>
        <input type=\"password\" class=\"form-control\" name=\"password\">
      </div>

      <div class=\"mb-3\">
        <label for=\"role\" class=\"form-label\">Yetki Seviyesi</label>
        <select class=\"form-select\" id=\"role\">
          <option>Yönetici</option>
          <option>Editor</option>
          <option>Gözlemci</option>
        </select>
      </div>

      <div class=\"form-check mb-3\">
        <input class=\"form-check-input\" type=\"checkbox\" id=\"rememberMe\">
        <label class=\"form-check-label\" for=\"rememberMe\">Beni Hatırla</label>
      </div>

      <div class=\"d-grid gap-2\">
        <button type=\"submit\" class=\"btn btn-primary\">Giriş Yap</button>
        <button type=\"reset\" class=\"btn btn-outline-secondary\">Temizle</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap 5 JS CDN (Popper dahil) -->
  <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>

</body>
</html>
", "admin/login.tpl", "D:\\xampp\\htdocs\\mvc\\app\\views\\uniweb\\admin\\login.tpl");
    }
}
