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

/* contact.tpl */
class __TwigTemplate_995b7e6538da4669c4b22d0c2af8cc53 extends Template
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
    body {
      background-color: #f8f9fa;
    }

    .contact-form {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #0d6efd;
    }
  </style>

  

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"col-md-8\">
        <div class=\"contact-form\">
          <h2 class=\"mb-4\">";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_heading"), "html", null, true);
        yield "</h2>
    \t\t\t";
        // line 29
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["session"] ?? null), "hasFlash", ["success"], "method", false, false, false, 29)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "    \t\t\t\t<div class=\"alert bg-success text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('session')->getCallable()("success"), "html", null, true);
            yield "</div>
    \t\t\t";
        }
        // line 32
        yield "
          ";
        // line 33
        $context["errors"] = $this->env->getFunction('session')->getCallable()("errors");
        // line 34
        yield "          ";
        if ((($tmp = ($context["errors"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 35
            yield "              ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["errors"] ?? null));
            foreach ($context['_seq'] as $context["field"] => $context["messages"]) {
                // line 36
                yield "                  <div class=\"alert bg-danger text-light\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = $context["messages"]) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[0] ?? null) : null), "html", null, true);
                yield "</div>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['field'], $context['messages'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 38
            yield "          ";
        }
        // line 39
        yield "
          <form id=\"contactForm\" method=\"POST\" action=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("contact.send", ["lang" => CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 40)]), "html", null, true);
        yield "\">
            <div class=\"mb-3\">
              <label for=\"name\" class=\"form-label\">";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_full_name"), "html", null, true);
        yield "</label>
              <input type=\"text\" class=\"form-control\" id=\"name\" name=\"name\" value=\"";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('old')->getCallable()("name"), "html", null, true);
        yield "\">
            </div>

            <div class=\"mb-3\">
              <label for=\"email\" class=\"form-label\">";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_email"), "html", null, true);
        yield "</label>
              <input type=\"text\" class=\"form-control\" id=\"email\" name=\"email\" value=\"";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('old')->getCallable()("email"), "html", null, true);
        yield "\">
            </div>

            <div class=\"mb-3\">
              <label for=\"message\" class=\"form-label\">";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_message"), "html", null, true);
        yield "</label>
              <textarea class=\"form-control\" id=\"message\" name=\"message\" rows=\"5\">";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('old')->getCallable()("nessage"), "html", null, true);
        yield "</textarea>
            </div>

            <button type=\"submit\" class=\"btn btn-primary\" name=\"send\">";
        // line 56
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_send"), "html", null, true);
        yield "</button>
            <div class=\"mt-3\" id=\"formMessage\" style=\"display:none;\"></div>
          </form>
        </div>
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
        return "contact.tpl";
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
        return array (  161 => 56,  155 => 53,  151 => 52,  144 => 48,  140 => 47,  133 => 43,  129 => 42,  124 => 40,  121 => 39,  118 => 38,  109 => 36,  104 => 35,  101 => 34,  99 => 33,  96 => 32,  90 => 30,  88 => 29,  84 => 28,  58 => 4,  51 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/layout.tpl' %}

{% block main %}
  <style>
    body {
      background-color: #f8f9fa;
    }

    .contact-form {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #0d6efd;
    }
  </style>

  

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"col-md-8\">
        <div class=\"contact-form\">
          <h2 class=\"mb-4\">{{ lang('contact_heading') }}</h2>
    \t\t\t{% if session.hasFlash('success') %}
    \t\t\t\t<div class=\"alert bg-success text-light\">{{ session('success') }}</div>
    \t\t\t{% endif %}

          {% set errors = session('errors') %}
          {% if errors %}
              {% for field, messages in errors %}
                  <div class=\"alert bg-danger text-light\">{{ messages[0] }}</div>
              {% endfor %}
          {% endif %}

          <form id=\"contactForm\" method=\"POST\" action=\"{{ route('contact.send', {'lang': data.lang}) }}\">
            <div class=\"mb-3\">
              <label for=\"name\" class=\"form-label\">{{ lang('contact_full_name') }}</label>
              <input type=\"text\" class=\"form-control\" id=\"name\" name=\"name\" value=\"{{ old('name') }}\">
            </div>

            <div class=\"mb-3\">
              <label for=\"email\" class=\"form-label\">{{ lang('contact_email') }}</label>
              <input type=\"text\" class=\"form-control\" id=\"email\" name=\"email\" value=\"{{ old('email') }}\">
            </div>

            <div class=\"mb-3\">
              <label for=\"message\" class=\"form-label\">{{ lang('contact_message') }}</label>
              <textarea class=\"form-control\" id=\"message\" name=\"message\" rows=\"5\">{{ old('nessage') }}</textarea>
            </div>

            <button type=\"submit\" class=\"btn btn-primary\" name=\"send\">{{ lang('contact_send') }}</button>
            <div class=\"mt-3\" id=\"formMessage\" style=\"display:none;\"></div>
          </form>
        </div>
      </div>
    </div>
  </div>

{% endblock %}", "contact.tpl", "D:\\xampp\\htdocs\\mvc\\app\\views\\uniweb\\contact.tpl");
    }
}
