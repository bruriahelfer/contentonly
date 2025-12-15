<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* themes/contentonly/templates/layout/page.html.twig */
class __TwigTemplate_8c08a6813b0bd2ff95e992ae96c6d4075a36d1db5373b31432840f3247318f4d extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->env->getExtension('\Twig\Extension\SandboxExtension');
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 45
        echo "
  
<div class=\"layout-container\">

  <header role=\"banner\">
    <div class=\"width-wrapper\">
    <div class=\"mobile-menu\">
      <div id=\"menu-toggle\" class=\"only-mobile\">
        <div id=\"hamburger\">
          <span></span>
          <span></span>
          <span></span>
        </div>
        <div id=\"cross\">
          <span></span>
          <span></span>
        </div>
      </div>
      ";
        // line 63
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "top", [], "any", false, false, true, 63), 63, $this->source), "html", null, true);
        echo "
    </div>
      <div class=\"menu-wrapper\">
        ";
        // line 66
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "menu", [], "any", false, false, true, 66), 66, $this->source), "html", null, true);
        echo "
      </div>
      <div class=\"logo\">
          <a href=\"";
        // line 69
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["front_url"] ?? null), 69, $this->source), "html", null, true);
        echo "\" rel=\"home\" class=\"site-logo\"><img src=\"/themes/contentonly/images/contentonly-logo.png\"></a>
      </div>
    </div>
  </header>

  ";
        // line 74
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "breadcrumb", [], "any", false, false, true, 74), 74, $this->source), "html", null, true);
        echo "

  <main role=\"main\">
    <a id=\"main-content\" tabindex=\"-1\"></a>";
        // line 78
        echo "

    ";
        // line 80
        if (twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 80)) {
            // line 81
            echo "      <aside class=\"layout-sidebar-first\" role=\"complementary\">
        ";
            // line 82
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 82), 82, $this->source), "html", null, true);
            echo "
      </aside>
    ";
        }
        // line 85
        echo "    
    <div class=\"layout-content\">
        ";
        // line 87
        if ( !($context["node"] ?? null)) {
            // line 88
            echo "            ";
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "title", [], "any", false, false, true, 88), 88, $this->source), "html", null, true);
            echo "
        ";
        }
        // line 90
        echo "        ";
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 90), 90, $this->source), "html", null, true);
        echo "
        ";
        // line 91
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom", [], "any", false, false, true, 91), 91, $this->source), "html", null, true);
        echo "
    </div>";
        // line 93
        echo "
    ";
        // line 94
        if (twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 94)) {
            // line 95
            echo "      <aside class=\"layout-sidebar-second\" role=\"complementary\">
        ";
            // line 96
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 96), 96, $this->source), "html", null, true);
            echo "
      </aside>
    ";
        }
        // line 99
        echo "
  </main>

  <footer role=\"contentinfo\">
    <div class=\"top\">
      <div class=\"width-wrapper\">
        ";
        // line 105
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "footer_top", [], "any", false, false, true, 105), 105, $this->source), "html", null, true);
        echo "
      </div>
    </div>
    <div class=\"bottom\">
      <div class=\"width-wrapper\">
        <div class=\"right\">
          ";
        // line 111
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 111), 111, $this->source), "html", null, true);
        echo "
          <div class=\"credit\">";
        // line 112
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("All rights reserved"));
        echo "</div>
          <div class=\"credit-comrax only-mobile-small\"><a href=\"https://comrax.com\">";
        // line 113
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Developed & Design by"));
        echo "<img src=\"/themes/contentonly/images/logo-comrax.svg\"></a></div>
        </div>
        <div class=\"left\">
          <div class=\"logo\">
            <a href=\"";
        // line 117
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["front_url"] ?? null), 117, $this->source), "html", null, true);
        echo "\" rel=\"home\" class=\"site-logo\"><img src=\"/themes/contentonly/images/contentonly-logo.png\"></a>
          </div>
          <div class=\"credit-comrax only-desktop-small\"><a href=\"https://comrax.com\">";
        // line 119
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Developed & Design by"));
        echo "<img src=\"/themes/contentonly/images/logo-comrax.svg\"></a></div>
        </div>
      </div>
    </div>
  </footer>

</div>";
    }

    public function getTemplateName()
    {
        return "themes/contentonly/templates/layout/page.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  172 => 119,  167 => 117,  160 => 113,  156 => 112,  152 => 111,  143 => 105,  135 => 99,  129 => 96,  126 => 95,  124 => 94,  121 => 93,  117 => 91,  112 => 90,  106 => 88,  104 => 87,  100 => 85,  94 => 82,  91 => 81,  89 => 80,  85 => 78,  79 => 74,  71 => 69,  65 => 66,  59 => 63,  39 => 45,);
    }

    public function getSourceContext()
    {
        return new Source("", "themes/contentonly/templates/layout/page.html.twig", "/home/contentonly/public_html/live/web/themes/contentonly/templates/layout/page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("if" => 80);
        static $filters = array("escape" => 63, "t" => 112);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['if'],
                ['escape', 't'],
                []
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
