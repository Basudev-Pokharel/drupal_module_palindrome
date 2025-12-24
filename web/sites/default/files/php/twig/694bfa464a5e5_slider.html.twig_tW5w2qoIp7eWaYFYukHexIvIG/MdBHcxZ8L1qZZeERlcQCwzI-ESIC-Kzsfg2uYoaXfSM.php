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

/* @mahi/parts/slider.html.twig */
class __TwigTemplate_91c8c8a3bd0a384d2a069d404d2019e5 extends Template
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
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("mahi/slider"), "html", null, true);
        yield "
<div class=\"slider\">
  <div class=\"container\">
    <div class=\"splide\" role=\"group\" aria-label=\"webSite slider\">
      <div class=\"splide__track\">
        <ul class=\"splide__list\">
          ";
        // line 7
        if ((($context["slider_code"] ?? null) != "")) {
            // line 8
            yield "            ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(Twig\Extension\CoreExtension::striptags(($context["slider_code"] ?? null), "<ol>,<ul>,<li>,<p>,<a>,<img>,<video>,<audio>,<h1>,<h2>,<h3>,<h4>,<em>,<strong>,<br>,<i>,<div>,<span>,<button>,<mark>,<hr>,<del>,<sup>,<sub>,<svg>"));
            yield "
          ";
        } else {
            // line 10
            yield "          <li class=\"splide__slide\">
            <div class=\"slider-text\">
              <h2>This is palindrome module.</h2>
              <p>This is theme modified for the Palindrome module to show here :) 
              Click the button belows for reaching there please
              </p>
              <div><a class=\"button\" href=\"http://module-assignment-app.lndo.site/palindrome-assignment-module/palindrome\">Get to palindrome route</a> <a class=\"button-secondary\" href=\"http://module-assignment-app.lndo.site/palindrome-assignment-module/palindrome\">Palindrome Module</a></div>
            </div>
            <div class=\"slider-img\">
              <img src=\"";
            // line 19
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/demo/slider1.svg\" alt=\"Multipurpose Drupal theme\" />
            </div>
          </li>
          <li class=\"splide__slide\">
            <div class=\"slider-text\">
              <h2>Welcome to Drupal Dashboard where you will find out the palindrome module</h2>
              <p>Nothing here, not gonna bore you 🫰</p>
            <div><a class=\"button\" href=\"http://module-assignment-app.lndo.site/palindrome-assignment-module/palindrome\">Get Palindrome module</a> <a class=\"button-secondary\" href=\"http://module-assignment-app.lndo.site/palindrome-assignment-module/palindrome\">Go to Palindrome module</a></div>
            </div>
            <div class=\"slider-img\">
              <img src=\"";
            // line 29
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/demo/slider2.svg\" alt=\"Drupar Design Studio\" />
            </div>
          </li>
          <li class=\"splide__slide\">
            <div class=\"slider-text\">
              <h2>I Create Awesome Drupal Modules</h2>
              <p>Please check this module here as well please</p>
            <div><a class=\"button\" href=\"http://module-assignment-app.lndo.site/palindrome-assignment-module/palindrome\">Palindrome module</a> <a class=\"button-secondary\" href=\"http://module-assignment-app.lndo.site/palindrome-assignment-module/palindrome\">Go to Module</a></div>
            </div>
            <div class=\"slider-img\">
              <img src=\"";
            // line 39
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/demo/slider3.svg\" alt=\"Awesome Drupal Theme\" />
            </div>
          </li>
          ";
        }
        // line 43
        yield "        </ul>
      </div><!--/splide__track -->
    </div><!--/splide-->
  </div><!--/container-->
</div><!--/slider-->
<script>
  document.addEventListener( 'DOMContentLoaded', function() {
    var splide = new Splide( '.splide', {
      perPage: 1,
      autoplay: true,
      rewind: true,
      pauseOnHover: false,
      interval: 5000,
      arrowPath: 'M0.5 1L20 20.5L0.5 41.5',
    } );
    splide.mount();
  } );
</script>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["slider_code", "directory"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@mahi/parts/slider.html.twig";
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
        return array (  105 => 43,  98 => 39,  85 => 29,  72 => 19,  61 => 10,  55 => 8,  53 => 7,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@mahi/parts/slider.html.twig", "/app/web/themes/contrib/mahi/templates/parts/slider.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 7];
        static $filters = ["escape" => 1, "raw" => 8, "striptags" => 8];
        static $functions = ["attach_library" => 1];

        try {
            $this->sandbox->checkSecurity(
                ['if'],
                ['escape', 'raw', 'striptags'],
                ['attach_library'],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
