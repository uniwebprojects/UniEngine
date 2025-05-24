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

/* register.tpl */
class __TwigTemplate_6ae22102329f9e02f92e653d2d93438c extends Template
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

        $this->blocks = [
            'main' => [$this, 'block_main'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "layouts/layout.tpl";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("layouts/layout.tpl", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_main(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "  <style>
      .register-container {
          background: #fff;
          padding: 30px;
          border-radius: 10px;
          width: 100%;
          max-width: 400px;
          box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      }

      h2 {
          text-align: center;
          margin-bottom: 20px;
          color: #333;
      }

      .form-group {
          margin-bottom: 15px;
      }

      label {
          display: block;
          margin-bottom: 6px;
          font-weight: bold;
          color: #555;
      }

      input {
          width: 100%;
          padding: 10px 12px;
          border: 1px solid #ccc;
          border-radius: 6px;
          font-size: 14px;
          transition: border-color 0.3s;
      }

      input:focus {
          border-color: #007bff;
          outline: none;
      }

      .btn {
          width: 100%;
          padding: 12px;
          background: #007bff;
          border: none;
          color: white;
          font-size: 16px;
          border-radius: 6px;
          cursor: pointer;
          transition: background 0.3s;
      }

      .btn:hover {
          background: #0056b3;
      }

      .error {
          color: red;
          font-size: 14px;
          margin-bottom: 10px;
          text-align: center;
      }

      .alert {
        border-radius: 0 0 5px 5px;
      }
  </style>

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"register-container\">
          <h2>Kayıt Ol</h2>

          ";
        // line 78
        if ((($tmp = $this->env->getFunction('session')->getCallable()("success")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 79
            yield "            <div class=\"alert bg-success text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->env->getFunction('session')->getCallable()(), "getFlash", ["success"], "method", false, false, false, 79), "html", null, true);
            yield "</div>
          ";
        }
        // line 81
        yield "
          ";
        // line 82
        $context["errors"] = CoreExtension::getAttribute($this->env, $this->source, $this->env->getFunction('session')->getCallable()(), "getFlash", ["errors"], "method", false, false, false, 82);
        // line 83
        yield "
          <form method=\"post\">
            ";
        // line 85
        yield $this->env->getFunction('csrf')->getCallable()();
        yield "
              <div class=\"form-group\">
                  <label for=\"username\">Kullanıcı Adı</label>
                  <input type=\"text\" name=\"username\" id=\"username\">
                  ";
        // line 89
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "username", [], "any", true, true, false, 89) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "username", [], "any", false, true, false, 89), 0, [], "array", true, true, false, 89))) {
            // line 90
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "username", [], "any", false, false, false, 90)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 92
        yield "              </div>

              <div class=\"form-group\">
                  <label for=\"email\">E-posta</label>
                  <input type=\"email\" name=\"email\" id=\"email\">
                  ";
        // line 97
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", true, true, false, 97) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, true, false, 97), 0, [], "array", true, true, false, 97))) {
            // line 98
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v1 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, false, false, 98)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 100
        yield "              </div>

              <div class=\"form-group\">
                  <label for=\"password\">Şifre</label>
                  <input type=\"password\" name=\"password\" id=\"password\">
                  ";
        // line 105
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", true, true, false, 105) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", false, true, false, 105), 0, [], "array", true, true, false, 105))) {
            // line 106
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v2 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", false, false, false, 106)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 108
        yield "              </div>

              <div class=\"form-group\">
                  <label for=\"password2\">Şifre Tekrar</label>
                  <input type=\"password\" name=\"password2\" id=\"password2\">
                  ";
        // line 113
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password2", [], "any", true, true, false, 113) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password2", [], "any", false, true, false, 113), 0, [], "array", true, true, false, 113))) {
            // line 114
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v3 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password2", [], "any", false, false, false, 114)) && is_array($_v3) || $_v3 instanceof ArrayAccess ? ($_v3[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 116
        yield "              </div>

              <button type=\"submit\" class=\"btn\">Kayıt Ol</button>
          </form>
      </div>
    </div>
  </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "register.tpl";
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
        return array (  211 => 116,  205 => 114,  203 => 113,  196 => 108,  190 => 106,  188 => 105,  181 => 100,  175 => 98,  173 => 97,  166 => 92,  160 => 90,  158 => 89,  151 => 85,  147 => 83,  145 => 82,  142 => 81,  136 => 79,  134 => 78,  58 => 4,  51 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/layout.tpl' %}

{% block main %}
  <style>
      .register-container {
          background: #fff;
          padding: 30px;
          border-radius: 10px;
          width: 100%;
          max-width: 400px;
          box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      }

      h2 {
          text-align: center;
          margin-bottom: 20px;
          color: #333;
      }

      .form-group {
          margin-bottom: 15px;
      }

      label {
          display: block;
          margin-bottom: 6px;
          font-weight: bold;
          color: #555;
      }

      input {
          width: 100%;
          padding: 10px 12px;
          border: 1px solid #ccc;
          border-radius: 6px;
          font-size: 14px;
          transition: border-color 0.3s;
      }

      input:focus {
          border-color: #007bff;
          outline: none;
      }

      .btn {
          width: 100%;
          padding: 12px;
          background: #007bff;
          border: none;
          color: white;
          font-size: 16px;
          border-radius: 6px;
          cursor: pointer;
          transition: background 0.3s;
      }

      .btn:hover {
          background: #0056b3;
      }

      .error {
          color: red;
          font-size: 14px;
          margin-bottom: 10px;
          text-align: center;
      }

      .alert {
        border-radius: 0 0 5px 5px;
      }
  </style>

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"register-container\">
          <h2>Kayıt Ol</h2>

          {% if session('success') %}
            <div class=\"alert bg-success text-light\">{{ session().getFlash('success') }}</div>
          {% endif %}

          {% set errors = session().getFlash('errors') %}

          <form method=\"post\">
            {{ csrf() }}
              <div class=\"form-group\">
                  <label for=\"username\">Kullanıcı Adı</label>
                  <input type=\"text\" name=\"username\" id=\"username\">
                  {% if errors.username is defined and errors.username[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.username[0] }}</div>
                  {% endif %}
              </div>

              <div class=\"form-group\">
                  <label for=\"email\">E-posta</label>
                  <input type=\"email\" name=\"email\" id=\"email\">
                  {% if errors.email is defined and errors.email[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.email[0] }}</div>
                  {% endif %}
              </div>

              <div class=\"form-group\">
                  <label for=\"password\">Şifre</label>
                  <input type=\"password\" name=\"password\" id=\"password\">
                  {% if errors.password is defined and errors.password[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.password[0] }}</div>
                  {% endif %}
              </div>

              <div class=\"form-group\">
                  <label for=\"password2\">Şifre Tekrar</label>
                  <input type=\"password\" name=\"password2\" id=\"password2\">
                  {% if errors.password2 is defined and errors.password2[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.password2[0] }}</div>
                  {% endif %}
              </div>

              <button type=\"submit\" class=\"btn\">Kayıt Ol</button>
          </form>
      </div>
    </div>
  </div>
{% endblock %}
", "register.tpl", "D:\\xampp\\htdocs\\mvc\\app\\view\\register.tpl");
    }
}
