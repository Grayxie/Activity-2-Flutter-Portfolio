<?php
session_start();

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Laravel-inspired routing
class Router {
    private $routes = [];
    
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }
    
    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        $path = parse_url($uri, PHP_URL_PATH);
        
        // Handle query parameter routing for compatibility
        if ($path === '/' && isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'about':
                    return ['title' => 'About - Mary Grace E. Tumpang', 'content' => 'about'];
                case 'portfolio':
                    return ['title' => 'Portfolio - Mary Grace E. Tumpang', 'content' => 'portfolio'];
                case 'contact':
                    return ['title' => 'Contact - Mary Grace E. Tumpang', 'content' => 'contact'];
                default:
                    return ['title' => 'Mary Grace E. Tumpang - BSIT Student Portfolio', 'content' => 'home'];
            }
        }
        
        // Handle path-based routing
        if (isset($this->routes[$method][$path])) {
            return $this->routes[$method][$path]();
        }
        
        // 404 handling
        http_response_code(404);
        return ['title' => 'Page Not Found - Mary Grace E. Tumpang', 'content' => '404'];
    }
}

// Route definitions (Laravel-inspired)
$router = new Router();

$router->get('/', function() {
    return ['title' => 'Mary Grace E. Tumpang - BSIT Student Portfolio', 'content' => 'home'];
});

$router->get('/about', function() {
    return ['title' => 'About - Mary Grace E. Tumpang', 'content' => 'about'];
});

$router->get('/portfolio', function() {
    return ['title' => 'Portfolio - Mary Grace E. Tumpang', 'content' => 'portfolio'];
});

$router->get('/contact', function() {
    return ['title' => 'Contact - Mary Grace E. Tumpang', 'content' => 'contact'];
});

$router->post('/contact', function() {
    require_once 'contact_process.php';
    // contact_process.php handles the logic and redirects
});

// Resolve current route
$route = $router->resolve();
$title = $route['title'];
$content = $route['content'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Lora:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" style="background: linear-gradient(135deg, #fefcfe 0%, #f9f5f8 100%); box-shadow: 0 2px 15px rgba(216, 180, 216, 0.15);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Mary Grace E. Tumpang</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'home' ? 'active' : ''; ?>" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'about' ? 'active' : ''; ?>" href="/about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'portfolio' ? 'active' : ''; ?>" href="/portfolio">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'contact' ? 'active' : ''; ?>" href="/contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        <?php include "pages/{$content}.php"; ?>
    </main>

    <!-- Footer -->
    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2025 Mary Grace E. Tumpang. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>