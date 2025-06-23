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
class __TwigTemplate_31d77ea22180d112f4482daf7df7f586 extends Template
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

              
          ";
        // line 19
        $context["content"] = "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Labore error animi consectetur ut nesciunt commodi, quia perferendis a sint. Nisi sequi distinctio deleniti nobis maiores deserunt temporibus, saepe ipsa earum nostrum quod rerum doloribus? Praesentium fugiat illum modi odit quis fuga! Eos laudantium quisquam a eveniet ipsa quasi eum neque cum odit, culpa repellendus laborum, illo corporis obcaecati molestiae ex. Esse dicta deleniti nobis possimus reprehenderit quod quisquam earum numquam magni. Ipsa alias pariatur, similique eaque consequatur accusamus dignissimos consequuntur aut debitis, cum adipisci ipsam error earum itaque eos obcaecati a molestias voluptates modi, nostrum et. Dolores accusamus non amet omnis iure. Mollitia, obcaecati a non incidunt ea tempora quasi suscipit ipsam perspiciatis aperiam sapiente inventore dolor voluptates libero doloremque laudantium hic! Perferendis, hic tempora, nostrum deserunt velit nisi fuga ad veniam consequuntur, vel sunt ab numquam sapiente placeat quibusdam ut fugit illum totam reiciendis itaque dolores id ipsam cum repudiandae! Quidem odio et eaque provident delectus id veniam unde porro minus. Vero repudiandae, voluptatibus omnis, explicabo fugit velit sapiente quos quia, doloribus ab animi. Eos atque temporibus delectus unde recusandae dolorum ut, possimus maiores cumque, in ab labore error nihil officia voluptates animi facilis pariatur, alias rerum libero. Voluptates atque totam excepturi quas minima deleniti at quo laborum perferendis eligendi. Nobis sed vero unde dignissimos. Sed cupiditate ratione voluptas reprehenderit eveniet et, asperiores libero, possimus voluptatem ipsa perspiciatis distinctio sequi? Rerum mollitia aliquam minima dicta quisquam et consequatur, optio similique perferendis earum deleniti, atque natus tempore perspiciatis odio hic suscipit dignissimos pariatur quaerat omnis corrupti excepturi. Laborum, blanditiis molestiae qui repellat aliquam ipsa eligendi at tempora vero possimus, dicta exercitationem pariatur perferendis, minus facere deleniti accusantium nisi. Nisi, sit ex neque porro voluptatibus eius, ab aliquam quas, assumenda iusto enim mollitia veritatis beatae aspernatur corrupti reprehenderit eaque fuga dolorum magnam veniam perspiciatis excepturi. Ab magnam eum blanditiis! Officia, beatae autem praesentium dolore itaque incidunt temporibus quo, possimus, laudantium quasi eligendi dolorem voluptatum necessitatibus numquam? Possimus, incidunt! Animi cumque alias incidunt, a ad vitae non enim tenetur quos minus doloremque! Delectus, at. Adipisci, ad? Laudantium a dicta dolores tenetur officiis eius? Molestiae, quasi? Delectus repudiandae voluptatibus et exercitationem eius praesentium repellat perspiciatis consectetur? Rem eum iste architecto enim consequuntur voluptate. Cumque incidunt omnis, velit maiores illo optio. Corporis veniam cumque quia velit ea quas dignissimos rem fugiat aspernatur aperiam aliquam perferendis, error et at porro, esse accusantium suscipit numquam ipsam dolorum cum quibusdam. Reiciendis, at accusamus quis nulla aspernatur doloribus placeat incidunt rem porro debitis, dolore, iure harum delectus enim magnam officiis. Quo repellendus nam adipisci error impedit reiciendis saepe rerum voluptate perferendis temporibus provident sit accusantium pariatur magni laudantium sunt quisquam doloremque, assumenda optio vel inventore consectetur cum non! Illum dolores rerum ut assumenda facilis. Nesciunt ab est fuga. Obcaecati ratione quo non porro facilis laborum assumenda expedita tenetur deleniti eveniet necessitatibus adipisci dolorem omnis quos, temporibus maxime debitis ut quas repellat ullam ab et suscipit. Ad dolorum maiores nulla, modi eius cumque nihil amet, rerum at itaque debitis!";
        // line 20
        yield "
          ";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(($context["content"] ?? null)), "truncate", [100, "..."], "method", false, false, false, 21), "html", null, true);
        yield "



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
        return array (  80 => 21,  77 => 20,  75 => 19,  58 => 4,  51 => 3,  40 => 1,);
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

              
          {% set content = 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Labore error animi consectetur ut nesciunt commodi, quia perferendis a sint. Nisi sequi distinctio deleniti nobis maiores deserunt temporibus, saepe ipsa earum nostrum quod rerum doloribus? Praesentium fugiat illum modi odit quis fuga! Eos laudantium quisquam a eveniet ipsa quasi eum neque cum odit, culpa repellendus laborum, illo corporis obcaecati molestiae ex. Esse dicta deleniti nobis possimus reprehenderit quod quisquam earum numquam magni. Ipsa alias pariatur, similique eaque consequatur accusamus dignissimos consequuntur aut debitis, cum adipisci ipsam error earum itaque eos obcaecati a molestias voluptates modi, nostrum et. Dolores accusamus non amet omnis iure. Mollitia, obcaecati a non incidunt ea tempora quasi suscipit ipsam perspiciatis aperiam sapiente inventore dolor voluptates libero doloremque laudantium hic! Perferendis, hic tempora, nostrum deserunt velit nisi fuga ad veniam consequuntur, vel sunt ab numquam sapiente placeat quibusdam ut fugit illum totam reiciendis itaque dolores id ipsam cum repudiandae! Quidem odio et eaque provident delectus id veniam unde porro minus. Vero repudiandae, voluptatibus omnis, explicabo fugit velit sapiente quos quia, doloribus ab animi. Eos atque temporibus delectus unde recusandae dolorum ut, possimus maiores cumque, in ab labore error nihil officia voluptates animi facilis pariatur, alias rerum libero. Voluptates atque totam excepturi quas minima deleniti at quo laborum perferendis eligendi. Nobis sed vero unde dignissimos. Sed cupiditate ratione voluptas reprehenderit eveniet et, asperiores libero, possimus voluptatem ipsa perspiciatis distinctio sequi? Rerum mollitia aliquam minima dicta quisquam et consequatur, optio similique perferendis earum deleniti, atque natus tempore perspiciatis odio hic suscipit dignissimos pariatur quaerat omnis corrupti excepturi. Laborum, blanditiis molestiae qui repellat aliquam ipsa eligendi at tempora vero possimus, dicta exercitationem pariatur perferendis, minus facere deleniti accusantium nisi. Nisi, sit ex neque porro voluptatibus eius, ab aliquam quas, assumenda iusto enim mollitia veritatis beatae aspernatur corrupti reprehenderit eaque fuga dolorum magnam veniam perspiciatis excepturi. Ab magnam eum blanditiis! Officia, beatae autem praesentium dolore itaque incidunt temporibus quo, possimus, laudantium quasi eligendi dolorem voluptatum necessitatibus numquam? Possimus, incidunt! Animi cumque alias incidunt, a ad vitae non enim tenetur quos minus doloremque! Delectus, at. Adipisci, ad? Laudantium a dicta dolores tenetur officiis eius? Molestiae, quasi? Delectus repudiandae voluptatibus et exercitationem eius praesentium repellat perspiciatis consectetur? Rem eum iste architecto enim consequuntur voluptate. Cumque incidunt omnis, velit maiores illo optio. Corporis veniam cumque quia velit ea quas dignissimos rem fugiat aspernatur aperiam aliquam perferendis, error et at porro, esse accusantium suscipit numquam ipsam dolorum cum quibusdam. Reiciendis, at accusamus quis nulla aspernatur doloribus placeat incidunt rem porro debitis, dolore, iure harum delectus enim magnam officiis. Quo repellendus nam adipisci error impedit reiciendis saepe rerum voluptate perferendis temporibus provident sit accusantium pariatur magni laudantium sunt quisquam doloremque, assumenda optio vel inventore consectetur cum non! Illum dolores rerum ut assumenda facilis. Nesciunt ab est fuga. Obcaecati ratione quo non porro facilis laborum assumenda expedita tenetur deleniti eveniet necessitatibus adipisci dolorem omnis quos, temporibus maxime debitis ut quas repellat ullam ab et suscipit. Ad dolorum maiores nulla, modi eius cumque nihil amet, rerum at itaque debitis!' %}

          {{ content|u.truncate(100, '...') }}



        </div>
      </div>
    </div>
  </div>

{% endblock %}", "about.tpl", "D:\\xampp\\htdocs\\mvc\\app\\views\\uniweb\\about.tpl");
    }
}
