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

/* main.tpl */
class __TwigTemplate_a8a6a01281b8dfe24da15f4295c40ad4 extends Template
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
            'title' => [$this, 'block_title'],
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
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " Main page ";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_main(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    <!-- Ana İçerik -->
    <div class=\"container mt-5\">
        <div class=\"row\">
            <div class=\"col-md-8\">
                <p>";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", true, true, false, 10)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "lang", [], "any", false, false, false, 10), "dil yok")) : ("dil yok")), "html", null, true);
        yield "</p>
                <h1>Hoşgeldiniz!</h1>
                <p>Bu, basit bir Bootstrap şablonu ile oluşturulmuş bir sayfadır...</p>
            </div>
            <div class=\"col-md-4\">
                <h2>Yan Panel</h2>
                <p>Burada yan panelin içeriği bulunuyor.</p>
            </div>
            <div>
                ";
        // line 19
        $macros["categories"] = $this->load("categories.tpl", 19)->unwrap();
        // line 20
        yield "
                ";
        // line 21
        yield $macros["categories"]->getTemplateForMacro("macro_render", $context, 21, $this->getSourceContext())->macro_render(...[CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "categories", [], "any", false, false, false, 21)]);
        yield "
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
        return "main.tpl";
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
        return array (  93 => 21,  90 => 20,  88 => 19,  76 => 10,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/layout.tpl' %}

{% block title %} Main page {% endblock %}

{% block main %}
    <!-- Ana İçerik -->
    <div class=\"container mt-5\">
        <div class=\"row\">
            <div class=\"col-md-8\">
                <p>{{ data.lang|default('dil yok') }}</p>
                <h1>Hoşgeldiniz!</h1>
                <p>Bu, basit bir Bootstrap şablonu ile oluşturulmuş bir sayfadır...</p>
            </div>
            <div class=\"col-md-4\">
                <h2>Yan Panel</h2>
                <p>Burada yan panelin içeriği bulunuyor.</p>
            </div>
            <div>
                {% import 'categories.tpl' as categories %}

                {{ categories.render(data.categories) }}
            </div>
        </div>
    </div>
{% endblock %}
", "main.tpl", "D:\\xampp\\htdocs\\mvc\\app\\views\\uniweb\\main.tpl");
    }
}
