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

/* about.tpl */
class __TwigTemplate_c8fac37abfce9dab51603759b4314169 extends Template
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
  </style>

  

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"col-md-8\">
        <div class=\"contact-form\">
          <h2 class=\"mb-4\">About</h2>

              
          About sayfasi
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
        return "about.tpl";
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
        return array (  58 => 4,  51 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/layout.tpl' %}

{% block main %}
  <style>
    body {
      background-color: #f8f9fa;
    }
  </style>

  

  <div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
      <div class=\"col-md-8\">
        <div class=\"contact-form\">
          <h2 class=\"mb-4\">About</h2>

              
          About sayfasi
        </div>
      </div>
    </div>
  </div>

{% endblock %}", "about.tpl", "D:\\xampp\\htdocs\\mvc\\app\\views\\uniweb\\about.tpl");
    }
}
