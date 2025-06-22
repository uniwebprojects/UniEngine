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
class __TwigTemplate_375d0989dacbf7bc30419e4dc6ec3f20 extends Template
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
          border-radius: 0;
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
          color: white;
      }

      .error {
          color: red;
          font-size: 14px;
          margin-bottom: 10px;
          text-align: center;
      }

      .alert {
        border-radius: 0;
      }

      .form-group .alert::before {
        content: '';
        position: absolute;
        transform: translate(-50%, -50%);
        top: -5px;
        left: 26px;
        width: 0; 
        height: 0; 
        border-left: 10px solid transparent;
        border-right: 10px solid transparent;
        border-bottom: 10px solid rgb(220,53,69);
      }
  </style>

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"register-container\">
          <h2>Kayıt Ol</h2>

          ";
        // line 92
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["session"] ?? null), "hasFlash", ["success"], "method", false, false, false, 92)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 93
            yield "            <div class=\"alert bg-success text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('session')->getCallable()("success"), "html", null, true);
            yield "</div>
          ";
        }
        // line 95
        yield "
          ";
        // line 96
        $context["errors"] = $this->env->getFunction('session')->getCallable()("errors");
        // line 97
        yield "
          ";
        // line 98
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "extension_error", [], "any", true, true, false, 98)) {
            // line 99
            yield "            <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "extension_error", [], "any", false, false, false, 99), "html", null, true);
            yield "</div>
          ";
        }
        // line 101
        yield "
          <form method=\"post\" action=\"";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("register.register"), "html", null, true);
        yield "\">
              <div class=\"form-group\">
                  <label for=\"username\">Kullanıcı Adı</label>
                  <input type=\"text\" name=\"username\" id=\"username\" autocomplete=\"on\">
                  ";
        // line 106
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "username", [], "any", true, true, false, 106) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "username", [], "any", false, true, false, 106), 0, [], "array", true, true, false, 106))) {
            // line 107
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "username", [], "any", false, false, false, 107)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 109
        yield "              </div>

              <div class=\"form-group\">
                  <label for=\"email\">E-posta</label>
                  <input type=\"email\" name=\"email\" id=\"email\" autocomplete=\"on\">
                  ";
        // line 114
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", true, true, false, 114) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, true, false, 114), 0, [], "array", true, true, false, 114))) {
            // line 115
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v1 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, false, false, 115)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 117
        yield "              </div>

              <div class=\"form-group\">
                  <label for=\"password\">Şifre</label>
                  <input type=\"password\" name=\"password\" id=\"password\" autocomplete=\"on\">
                  ";
        // line 122
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", true, true, false, 122) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", false, true, false, 122), 0, [], "array", true, true, false, 122))) {
            // line 123
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v2 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", false, false, false, 123)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 125
        yield "              </div>

              <div class=\"form-group\">
                  <label for=\"password2\">Şifre Tekrar</label>
                  <input type=\"password\" name=\"password2\" id=\"password2\" autocomplete=\"on\">
                  ";
        // line 130
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password2", [], "any", true, true, false, 130) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password2", [], "any", false, true, false, 130), 0, [], "array", true, true, false, 130))) {
            // line 131
            yield "                    <div class=\"alert bg-danger text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v3 = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password2", [], "any", false, false, false, 131)) && is_array($_v3) || $_v3 instanceof ArrayAccess ? ($_v3[0] ?? null) : null), "html", null, true);
            yield "</div>
                  ";
        }
        // line 133
        yield "              </div>

              <button type=\"submit\" class=\"btn\">Kayıt Ol</button>
          </form>
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll('.form-group input').forEach(input => {
      const group = input.closest('.form-group');
      const alertBox = group?.querySelector('.alert');

      const toggleAlert = () => {
        if (!alertBox) return;
        if (input.value.trim() !== '') {
          alertBox.style.display = 'none';
        } else {
          alertBox.style.display = 'block';
        }
      };

      input.addEventListener('focus', toggleAlert);
      input.addEventListener('input', toggleAlert);
      input.addEventListener('blur', toggleAlert);

      toggleAlert();
    });
  </script>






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
        return array (  235 => 133,  229 => 131,  227 => 130,  220 => 125,  214 => 123,  212 => 122,  205 => 117,  199 => 115,  197 => 114,  190 => 109,  184 => 107,  182 => 106,  175 => 102,  172 => 101,  166 => 99,  164 => 98,  161 => 97,  159 => 96,  156 => 95,  150 => 93,  148 => 92,  58 => 4,  51 => 3,  40 => 1,);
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
          border-radius: 0;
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
          color: white;
      }

      .error {
          color: red;
          font-size: 14px;
          margin-bottom: 10px;
          text-align: center;
      }

      .alert {
        border-radius: 0;
      }

      .form-group .alert::before {
        content: '';
        position: absolute;
        transform: translate(-50%, -50%);
        top: -5px;
        left: 26px;
        width: 0; 
        height: 0; 
        border-left: 10px solid transparent;
        border-right: 10px solid transparent;
        border-bottom: 10px solid rgb(220,53,69);
      }
  </style>

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"register-container\">
          <h2>Kayıt Ol</h2>

          {% if session.hasFlash('success') %}
            <div class=\"alert bg-success text-light\">{{ session('success') }}</div>
          {% endif %}

          {% set errors = session('errors') %}

          {% if errors.extension_error is defined %}
            <div class=\"alert bg-danger text-light\">{{ errors.extension_error }}</div>
          {% endif %}

          <form method=\"post\" action=\"{{ route('register.register') }}\">
              <div class=\"form-group\">
                  <label for=\"username\">Kullanıcı Adı</label>
                  <input type=\"text\" name=\"username\" id=\"username\" autocomplete=\"on\">
                  {% if errors.username is defined and errors.username[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.username[0] }}</div>
                  {% endif %}
              </div>

              <div class=\"form-group\">
                  <label for=\"email\">E-posta</label>
                  <input type=\"email\" name=\"email\" id=\"email\" autocomplete=\"on\">
                  {% if errors.email is defined and errors.email[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.email[0] }}</div>
                  {% endif %}
              </div>

              <div class=\"form-group\">
                  <label for=\"password\">Şifre</label>
                  <input type=\"password\" name=\"password\" id=\"password\" autocomplete=\"on\">
                  {% if errors.password is defined and errors.password[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.password[0] }}</div>
                  {% endif %}
              </div>

              <div class=\"form-group\">
                  <label for=\"password2\">Şifre Tekrar</label>
                  <input type=\"password\" name=\"password2\" id=\"password2\" autocomplete=\"on\">
                  {% if errors.password2 is defined and errors.password2[0] is defined %}
                    <div class=\"alert bg-danger text-light\">{{ errors.password2[0] }}</div>
                  {% endif %}
              </div>

              <button type=\"submit\" class=\"btn\">Kayıt Ol</button>
          </form>
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll('.form-group input').forEach(input => {
      const group = input.closest('.form-group');
      const alertBox = group?.querySelector('.alert');

      const toggleAlert = () => {
        if (!alertBox) return;
        if (input.value.trim() !== '') {
          alertBox.style.display = 'none';
        } else {
          alertBox.style.display = 'block';
        }
      };

      input.addEventListener('focus', toggleAlert);
      input.addEventListener('input', toggleAlert);
      input.addEventListener('blur', toggleAlert);

      toggleAlert();
    });
  </script>






{% endblock %}
", "register.tpl", "D:\\xampp\\htdocs\\mvc\\app\\views\\uniweb\\register.tpl");
    }
}
