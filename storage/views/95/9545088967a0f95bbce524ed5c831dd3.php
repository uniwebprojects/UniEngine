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
class __TwigTemplate_c443f4044abd70080dabb42662769320 extends Template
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
        if ((($tmp = $this->env->getFunction('session')->getCallable()("success")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "    \t\t\t\t<div class=\"alert bg-success text-light\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["session"] ?? null), "getFlash", ["success"], "method", false, false, false, 30), "html", null, true);
            yield "</div>
    \t\t\t";
        }
        // line 32
        yield "
          ";
        // line 33
        $context["errors"] = CoreExtension::getAttribute($this->env, $this->source, $this->env->getFunction('session')->getCallable()(), "getFlash", ["errors"], "method", false, false, false, 33);
        // line 34
        yield "          ";
        if ((($tmp = ($context["errors"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 35
            yield "              ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["errors"] ?? null));
            foreach ($context['_seq'] as $context["field"] => $context["messages"]) {
                // line 36
                yield "                  ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
                foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                    // line 37
                    yield "                      <div class=\"alert bg-danger text-light\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                    yield "</div>
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 39
                yield "              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['field'], $context['messages'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 40
            yield "          ";
        }
        // line 41
        yield "
          <form id=\"contactForm\" method=\"POST\" action=\"";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('route')->getCallable()("contact.send"), "html", null, true);
        yield "\">
            ";
        // line 43
        yield $this->env->getFunction('csrf')->getCallable()();
        yield "
            <div class=\"mb-3\">
              <label for=\"name\" class=\"form-label\">";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_full_name"), "html", null, true);
        yield "</label>
              <input type=\"text\" class=\"form-control\" id=\"name\" name=\"name\">
            </div>

            <div class=\"mb-3\">
              <label for=\"email\" class=\"form-label\">";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_email"), "html", null, true);
        yield "</label>
              <input type=\"text\" class=\"form-control\" id=\"email\" name=\"email\">
            </div>

            <div class=\"mb-3\">
              <label for=\"message\" class=\"form-label\">";
        // line 55
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('lang')->getCallable()("contact_message"), "html", null, true);
        yield "</label>
              <textarea class=\"form-control\" id=\"message\" name=\"message\" rows=\"5\"></textarea>
            </div>

            <button type=\"submit\" class=\"btn btn-primary\" name=\"send\">";
        // line 59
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
        return array (  167 => 59,  160 => 55,  152 => 50,  144 => 45,  139 => 43,  135 => 42,  132 => 41,  129 => 40,  123 => 39,  114 => 37,  109 => 36,  104 => 35,  101 => 34,  99 => 33,  96 => 32,  90 => 30,  88 => 29,  84 => 28,  58 => 4,  51 => 3,  40 => 1,);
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
    \t\t\t{% if session('success') %}
    \t\t\t\t<div class=\"alert bg-success text-light\">{{ session.getFlash('success') }}</div>
    \t\t\t{% endif %}

          {% set errors = session().getFlash('errors') %}
          {% if errors %}
              {% for field, messages in errors %}
                  {% for message in messages %}
                      <div class=\"alert bg-danger text-light\">{{ message }}</div>
                  {% endfor %}
              {% endfor %}
          {% endif %}

          <form id=\"contactForm\" method=\"POST\" action=\"{{ route('contact.send') }}\">
            {{ csrf() }}
            <div class=\"mb-3\">
              <label for=\"name\" class=\"form-label\">{{ lang('contact_full_name') }}</label>
              <input type=\"text\" class=\"form-control\" id=\"name\" name=\"name\">
            </div>

            <div class=\"mb-3\">
              <label for=\"email\" class=\"form-label\">{{ lang('contact_email') }}</label>
              <input type=\"text\" class=\"form-control\" id=\"email\" name=\"email\">
            </div>

            <div class=\"mb-3\">
              <label for=\"message\" class=\"form-label\">{{ lang('contact_message') }}</label>
              <textarea class=\"form-control\" id=\"message\" name=\"message\" rows=\"5\"></textarea>
            </div>

            <button type=\"submit\" class=\"btn btn-primary\" name=\"send\">{{ lang('contact_send') }}</button>
            <div class=\"mt-3\" id=\"formMessage\" style=\"display:none;\"></div>
          </form>
        </div>
      </div>
    </div>
  </div>

{% endblock %}", "contact.tpl", "D:\\xampp\\htdocs\\mvc\\app\\view\\contact.tpl");
    }
}
