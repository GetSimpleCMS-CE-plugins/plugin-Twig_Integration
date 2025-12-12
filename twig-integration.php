<?php
 
// Prevent direct access
if (!defined('IN_GS')) {
    die('You cannot load this page directly.');
}

// Plugin registration
$thisfile = basename(__FILE__, '.php');
register_plugin(
    $thisfile,
    'Twig Integration',
    '1.0',
    'multicolor',
    'https://getsimple-ce.ovh/donate',
    'Adds Twig template engine support to GetSimple CMS',
    'plugins',
    'show_twig_documentation'
);

// Sidebar menu entry
add_action('plugins-sidebar', 'createSideMenu', array($thisfile, 'Twig Integration Docs'));

// Check if Twig is installed
function is_twig_installed() {
    $autoloadPath = GSPLUGINPATH . 'twig-integration/vendor/autoload.php';
    return file_exists($autoloadPath);
}

// Twig autoloader (Composer)
if (is_twig_installed()) {
    require_once GSPLUGINPATH . 'twig-integration/vendor/autoload.php';
}

// Paths
function get_twig_cache_dir() {
    return GSCACHEPATH . 'twig/';
}

function get_twig_templates_dir() {
    global $TEMPLATE;
    $template = !empty($TEMPLATE) ? $TEMPLATE : 'default';
    return GSTHEMESPATH . $template . '/twig/';
}

/**
 * Admin page: documentation
 */
function show_twig_documentation() {
    $isInstalled = is_twig_installed();
    ?>
    <style>
        .twig-doc {
            max-width: 900px;
            line-height: 1.6;
        }
        .twig-doc h2 {
            color: #2f88c4;
            border-bottom: 2px solid #2f88c4;
            padding-bottom: 5px;
            margin-top: 30px;
        }
        .twig-doc h3 {
            color: #555;
            margin-top: 20px;
        }
        .twig-doc pre {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-left: 3px solid #2f88c4;
            padding: 15px;
            overflow-x: auto;
            border-radius: 4px;
        }
        .twig-doc code {
            background: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .twig-doc pre code {
            background: none;
            padding: 0;
        }
        .twig-doc .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 15px 0;
        }
        .twig-doc .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 15px 0;
        }
        .twig-doc .error-box {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 15px;
            margin: 15px 0;
        }
        .twig-doc .success-box {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding: 15px;
            margin: 15px 0;
        }
        .twig-doc ul {
            margin-left: 20px;
        }
        .twig-doc table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .twig-doc table th,
        .twig-doc table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .twig-doc table th {
            background: #f5f5f5;
            font-weight: bold;
        }
    </style>

    <div class="twig-doc">
        <h1>📖 Twig Integration Documentation</h1>
        
        <?php if (!$isInstalled): ?>
        <div class="error-box">
            <strong>⚠️ Twig Not Installed!</strong><br>
            Twig library is not installed. Please follow the installation instructions below.
        </div>
        <?php else: ?>
        <div class="success-box">
            <strong>✅ Twig Installed Successfully!</strong><br>
            Twig library is installed and ready to use.
        </div>
        <?php endif; ?>
        
        <div class="info-box">
            <strong>What is Twig?</strong><br>
            Twig is a modern, flexible and secure templating engine for PHP. It helps to keep the separation between logic and presentation in your website.
        </div>

        <h2>Installation</h2>
     
        <h3> Directory structure</h3>
        <p>The plugin will automatically create these directories (create this if not exists):</p>
        <ul>
            <li><code><?php echo get_twig_cache_dir(); ?></code> – cache for compiled templates</li>
            <li><code><?php echo get_twig_templates_dir(); ?></code> – location for your Twig templates</li>
        </ul>

        <h2>Basic usage</h2>

        <h3>In your GetSimple theme (template.php)</h3>
        <pre><code> 
 
&lt;?php 
// Render a Twig template
twig_template('page.twig', [
    'custom_var' =&gt; 'Sample value',
    'items' =&gt; ['Item 1', 'Item 2', 'Item 3']
]);
?&gt;

 </code></pre>

        <h3>Twig template (page.twig)</h3>
        <p>Create file: <code><?php echo get_twig_templates_dir(); ?>page.twig</code></p>
        <pre><code>&lt;div class="container"&gt;
    &lt;h1&gt;{{ page_title }}&lt;/h1&gt;
    
    &lt;div class="content"&gt;
        {{ page_content()|raw }}
    &lt;/div&gt;
    
    &lt;p&gt;{{ custom_var }}&lt;/p&gt;
    
    &lt;ul&gt;
    {% for item in items %}
        &lt;li&gt;{{ item }}&lt;/li&gt;
    {% endfor %}
    &lt;/ul&gt;
&lt;/div&gt;</code></pre>

        <h2>Available PHP helpers</h2>

        <h3>render_twig($template, $context = [])</h3>
        <p>Renders a Twig template and returns the result as a string.</p>
        <pre><code>$html = render_twig('partial.twig', ['name' =&gt; 'John']);</code></pre>

        <h3>twig_template($template, $data = [])</h3>
        <p>Renders a Twig template and echoes the result directly.</p>
        <pre><code>&lt;?php twig_template('card.twig', ['title' =&gt; 'Title']); ?&gt;</code></pre>

                <h2>Global variables in Twig</h2>

        <table>
            <thead>
                <tr>
                    <th>Variable/Function</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Example</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>site_url</code></td>
                    <td>Variable</td>
                    <td>Site URL</td>
                    <td><code>{{ site_url }}</code></td>
                </tr>
                <tr>
                    <td><code>site_name</code></td>
                    <td>Variable</td>
                    <td>Site name</td>
                    <td><code>{{ site_name }}</code></td>
                </tr>
                <tr>
                    <td><code>template</code></td>
                    <td>Variable</td>
                    <td>Current template directory name</td>
                    <td><code>{{ template }}</code></td>
                </tr>
                <tr>
                    <td><code>page_title</code></td>
                    <td>Variable</td>
                    <td>Current page title</td>
                    <td><code>{{ page_title }}</code></td>
                </tr>
                <tr>
                    <td><code>page_slug</code></td>
                    <td>Variable</td>
                    <td>Current page slug</td>
                    <td><code>{{ page_slug }}</code></td>
                </tr>
                <tr style="background-color: #e7f3ff;">
                    <td><code>page_content()</code></td>
                    <td>Function</td>
                    <td>Current page content (HTML) - lazy loaded</td>
                    <td><code>{{ page_content()|raw }}</code></td>
                </tr>
                <tr style="background-color: #e7f3ff;">
                    <td><code>menu(slug)</code></td>
                    <td>Function</td>
                    <td>Navigation HTML - lazy loaded. Optional parameter: page slug</td>
                    <td><code>{{ menu()|raw }}</code><br><code>{{ menu('index')|raw }}</code></td>
                </tr>
            </tbody>
        </table>

        <div class="info-box">
            <strong>💡 Performance Tip</strong><br>
            Functions marked as "lazy loaded" (like <code>page_content()</code> and <code>menu()</code>) are only executed when you call them in your template. 
            This means if you don't use them, they won't slow down your page rendering.
        </div>

        <h2>Template inheritance</h2>

        <h3>Base layout (base.twig)</h3>
        <pre><code>&lt;!DOCTYPE html&gt;
&lt;html lang="en"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;title&gt;{{ page_title }} - {{ site_name }}&lt;/title&gt;
    {% block stylesheets %}
        &lt;link rel="stylesheet" href="{{ site_url }}theme/style.css"&gt;
    {% endblock %}
&lt;/head&gt;
&lt;body&gt;
    &lt;header&gt;
        &lt;h1&gt;{{ site_name }}&lt;/h1&gt;
        &lt;nav&gt;{{ menu|raw }}&lt;/nav&gt;
    &lt;/header&gt;

    &lt;main&gt;
        {% block content %}{% endblock %}
    &lt;/main&gt;

    &lt;footer&gt;
        {% block footer %}
            &lt;p&gt;&copy; 2025 {{ site_name }}&lt;/p&gt;
        {% endblock %}
    &lt;/footer&gt;

    {% block scripts %}{% endblock %}
&lt;/body&gt;
&lt;/html&gt;</code></pre>

        <h3>Child template (page.twig)</h3>
        <pre><code>{% extends "base.twig" %}

{% block content %}
    &lt;article&gt;
        &lt;h1&gt;{{ page_title }}&lt;/h1&gt;
        {{ page_content|raw }}
    &lt;/article&gt;
{% endblock %}

{% block scripts %}
    &lt;script src="{{ site_url }}theme/script.js"&gt;&lt;/script&gt;
{% endblock %}</code></pre>

        <h2>Twig syntax basics</h2>

        <h3>Output variables</h3>
        <pre><code>{{ variable }}
{{ object.property }}
{{ array.0 }}
{{ array['key'] }}</code></pre>

        <h3>Filters</h3>
        <pre><code>{{ text|upper }}
{{ text|lower }}
{{ text|title }}
{{ text|length }}
{{ html_content|raw }}
{{ list|join(', ') }}
{{ date_var|date('Y-m-d') }}</code></pre>

        <h3>Conditions</h3>
        <pre><code>{% if users %}
    &lt;ul&gt;
        {% for user in users %}
            &lt;li&gt;{{ user.name }}&lt;/li&gt;
        {% endfor %}
    &lt;/ul&gt;
{% else %}
    &lt;p&gt;No users found.&lt;/p&gt;
{% endif %}</code></pre>

        <h3>Loops</h3>
        <pre><code>{% for item in items %}
    &lt;div&gt;
        {{ loop.index }}. {{ item }}
        {% if loop.first %}&lt;span&gt;First&lt;/span&gt;{% endif %}
        {% if loop.last %}&lt;span&gt;Last&lt;/span&gt;{% endif %}
    &lt;/div&gt;
{% endfor %}</code></pre>

        <h3>Includes</h3>
        <pre><code>{% include 'partials/header.twig' %}

{% include 'card.twig' with {'title': 'Title', 'content': 'Body'} %}</code></pre>

        <h2>Practical examples</h2>

        <h3>Product card (product-card.twig)</h3>
        <pre><code>&lt;div class="product-card"&gt;
    {% if product.image %}
        &lt;img src="{{ product.image }}" alt="{{ product.name }}"&gt;
    {% endif %}
    
    &lt;h3&gt;{{ product.name }}&lt;/h3&gt;
    &lt;p&gt;{{ product.description|slice(0, 100) }}...&lt;/p&gt;
    
    &lt;div class="price"&gt;
        {% if product.discount %}
            &lt;span class="old-price"&gt;{{ product.price }}&lt;/span&gt;
            &lt;span class="new-price"&gt;{{ product.price * (1 - product.discount) }}&lt;/span&gt;
        {% else %}
            {{ product.price }}
        {% endif %}
    &lt;/div&gt;
&lt;/div&gt;</code></pre>

        <h3>Usage in template.php</h3>
        <pre><code>&lt;?php
$products = [
    ['name' =&gt; 'Laptop', 'price' =&gt; 3000, 'discount' =&gt; 0.1, 'image' =&gt; 'laptop.jpg'],
    ['name' =&gt; 'Mouse',  'price' =&gt; 50,   'image' =&gt; 'mouse.jpg'],
];

twig_template('products.twig', ['products' =&gt; $products]);
?&gt;</code></pre>

        <h3>Products list template (products.twig)</h3>
        <pre><code>&lt;div class="products-grid"&gt;
    {% for product in products %}
        {% include 'product-card.twig' with {'product': product} %}
    {% endfor %}
&lt;/div&gt;</code></pre>

        <h2>Cache and security</h2>

        <div class="warning-box">
            <strong>Cache</strong><br>
            Twig compiles templates and stores them in cache. For development you can keep <code>auto_reload</code> enabled (it is enabled by default in this plugin). Cache directory: <code><?php echo get_twig_cache_dir(); ?></code>
        </div>

        <div class="warning-box">
            <strong>Escaping</strong><br>
            By default Twig escapes all variables. To output raw HTML use the <code>|raw</code> filter, e.g. <code>{{ page_content|raw }}</code>.
        </div>

        <h2>Debugging</h2>

        <p>The plugin enables Twig's debug extension. You can use:</p>
        <pre><code>{{ dump(variable) }}   {# dump one variable #}
{{ dump() }}          {# dump all variables #}</code></pre>

        <h2>Useful links</h2>

        <ul>
            <li><a href="https://twig.symfony.com/doc/3.x/" target="_blank">Official Twig documentation</a></li>
            <li><a href="https://twig.symfony.com/doc/3.x/templates.html" target="_blank">Template syntax</a></li>
            <li><a href="https://twig.symfony.com/doc/3.x/filters/index.html" target="_blank">Filters</a></li>
            <li><a href="https://twig.symfony.com/doc/3.x/functions/index.html" target="_blank">Functions</a></li>
            <li><a href="https://getcomposer.org/" target="_blank">Composer Installation</a></li>
        </ul>

        <h2>Troubleshooting</h2>
        <p>If something does not work, check:</p>
        <ul>
            <li>Twig is installed correctly via Composer in <code><?php echo GSPLUGINPATH; ?>twig-integration/</code></li>
            <li>The file <code><?php echo GSPLUGINPATH; ?>twig-integration/vendor/autoload.php</code> exists</li>
            <li>Directories have proper permissions (755)</li>
            <li>Templates are inside <code><?php echo get_twig_templates_dir(); ?></code></li>
            <li>Template filenames end with <code>.twig</code></li>
        </ul>
    </div>

    <footer style="background:#fafafa;border:solid 1px; padding:10px;text-align:center;">
			<p style="margin:0">Made with 
				<span class="credit-icon">❤️</span> especially for "
				<b><?php global $USR;echo $USR;?></b>". Is this plugin useful to you?
	
				<span class="w3-btn w3-khaki w3-border w3-border-red w3-round-xlarge">
					<a href="https://getsimple-ce.ovh/donate" target="_blank" class="donateButton">
						<b>Buy Us A Coffee </b>
						<svg
							xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle" width="24" height="24" viewBox="0 0 24 24">
							<path fill="currentColor" fill-opacity="0" d="M17 14v4c0 1.66 -1.34 3 -3 3h-6c-1.66 0 -3 -1.34 -3 -3v-4Z">
								<animate fill="freeze" attributeName="fill-opacity" begin="0.8s" dur="0.5s" values="0;1"/>
							</path>
							<g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
								<path stroke-dasharray="48" stroke-dashoffset="48" d="M17 9v9c0 1.66 -1.34 3 -3 3h-6c-1.66 0 -3 -1.34 -3 -3v-9Z">
									<animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="48;0"/>
								</path>
								<path stroke-dasharray="14" stroke-dashoffset="14" d="M17 9h3c0.55 0 1 0.45 1 1v3c0 0.55 -0.45 1 -1 1h-3">
									<animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s" dur="0.2s" values="14;0"/>
								</path>
								<mask id="lineMdCoffeeHalfEmptyFilledLoop0">
									<path stroke="#fff" d="M8 0c0 2-2 2-2 4s2 2 2 4-2 2-2 4 2 2 2 4M12 0c0 2-2 2-2 4s2 2 2 4-2 2-2 4 2 2 2 4M16 0c0 2-2 2-2 4s2 2 2 4-2 2-2 4 2 2 2 4">
										<animateMotion calcMode="linear" dur="3s" path="M0 0v-8" repeatCount="indefinite"/>
									</path>
								</mask>
								<rect width="24" height="0" y="7" fill="currentColor" mask="url(#lineMdCoffeeHalfEmptyFilledLoop0)">
									<animate fill="freeze" attributeName="y" begin="0.8s" dur="0.6s" values="7;2"/>
									<animate fill="freeze" attributeName="height" begin="0.8s" dur="0.6s" values="0;5"/>
								</rect>
							</g>
						</svg>
					</a>
				</span>
			</p>
		</footer>
    <?php
}

/**
 * Initialize Twig environment
 *//**
 * Initialize Twig environment
 */
function initTwig() {
    if (!is_twig_installed()) {
        return null;
    }
    
    global $SITEURL, $SITENAME, $TEMPLATE;
    
    $cacheDir = get_twig_cache_dir();
    $templatesDir = get_twig_templates_dir();
    
    // Ensure cache directory exists
    if (!file_exists($cacheDir)) {
        mkdir($cacheDir, 0755, true);
    }
    
    // Ensure templates directory exists
    if (!file_exists($templatesDir)) {
        mkdir($templatesDir, 0755, true);
    }
    
    try {
        // Loader configuration
        $loader = new \Twig\Loader\FilesystemLoader([
            $templatesDir,
            GSTHEMESPATH . (!empty($TEMPLATE) ? $TEMPLATE : 'default') . '/',
        ]);
        
        // Twig environment
        $twig = new \Twig\Environment($loader, [
            'cache'       => $cacheDir,
            'auto_reload' => true,
            'debug'       => true,
        ]);
        
        // Debug extension
        $twig->addExtension(new \Twig\Extension\DebugExtension());
        
        // Global GetSimple variables (tylko podstawowe, które są "tanie")
        $twig->addGlobal('site_url', $SITEURL);
        $twig->addGlobal('site_name', $SITENAME);
        $twig->addGlobal('template', $TEMPLATE);
        
        // Funkcja Twiga dla page_content - wywołana tylko gdy użyta w szablonie
        $twig->addFunction(new \Twig\TwigFunction('page_content', function() {
            return function_exists('get_page_content') ? get_page_content(false) : '';
        }));
        
        // Funkcja Twiga dla menu - wywołana tylko gdy użyta w szablonie
        $twig->addFunction(new \Twig\TwigFunction('menu', function($current_slug = null) {
            if (!function_exists('get_navigation')) {
                return '';
            }
            
            // Jeśli nie podano slug, pobierz aktualny
            if ($current_slug === null && function_exists('return_page_slug')) {
                $current_slug = return_page_slug();
            }
            
            return get_navigation($current_slug);
        }));
        
        // Custom filter example
        $twig->addFilter(new \Twig\TwigFilter('gs_url', function ($path) {
            return return_site_url() . $path;
        }));
        
        return $twig;
        
    } catch (Exception $e) {
        error_log('Twig initialization error: ' . $e->getMessage());
        return null;
    }
}


/**
 * Render a Twig template and return HTML
 */
function render_twig($template, $context = []) {
    if (!is_twig_installed()) {
        return '<div style="background: #f8d7da; border-left: 4px solid #dc3545; padding: 15px; margin: 15px 0;">
                <strong>Twig Not Installed</strong><br>
                Please install Twig via Composer. See plugin documentation for instructions.
                </div>';
    }
    
    $twig = initTwig();
    
    if ($twig === null) {
        return '<p>Twig initialization error</p>';
    }
    
    try {
        // Default GetSimple data (tylko podstawowe)
        $gsData = [
            'site_url'   => function_exists('return_site_url') ? return_site_url() : '',
            'site_name'  => function_exists('return_site_name') ? return_site_name() : '',
        ];
        
        // Add page-specific data only if available
        if (function_exists('return_page_title')) {
            $gsData['page_title'] = return_page_title();
        }
        if (function_exists('return_page_slug')) {
            $gsData['page_slug'] = return_page_slug();
        }
        
        $context = array_merge($gsData, $context);
        
        return $twig->render($template, $context);
        
    } catch (\Twig\Error\LoaderError $e) {
        return '<p>Template loading error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    } catch (\Twig\Error\RuntimeError $e) {
        return '<p>Template runtime error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    } catch (\Twig\Error\SyntaxError $e) {
        return '<p>Template syntax error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
}


/**
 * Echo a Twig template direct into your theme
 */
function twig_template($template, $data = []) {
    echo render_twig($template, $data);
}
