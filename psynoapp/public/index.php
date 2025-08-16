<?php

// Start the session
session_start();

// Include the configuration file
require_once __DIR__ . '/../config/config.php';

// Autoloader for classes
spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // no, move to the next registered autoloader
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // if the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Routing
use App\Core\Router;

$router = new Router();

// --- Define GET routes ---
$router->add('GET', '', 'HomeController', 'index');
$router->add('GET', 'home', 'HomeController', 'index');
$router->add('GET', 'login', 'AuthController', 'showLoginForm');
$router->add('GET', 'register', 'AuthController', 'showRegisterForm');
$router->add('GET', 'logout', 'AuthController', 'logout');
$router->add('GET', 'user/dashboard', 'HomeController', 'userDashboard');
$router->add('GET', 'psychologist/dashboard', 'HomeController', 'psychologistDashboard');
$router->add('GET', 'admin/dashboard', 'HomeController', 'adminDashboard');
$router->add('GET', 'chat', 'HomeController', 'chat');
$router->add('GET', 'psychologist/appointments', 'HomeController', 'psychologistAppointments');
$router->add('GET', 'psychologist/availability', 'HomeController', 'psychologistAvailability');
$router->add('GET', 'psychologist/clients', 'HomeController', 'psychologistClients');
$router->add('GET', 'admin/applications', 'HomeController', 'adminApplications');
$router->add('GET', 'admin/users', 'HomeController', 'adminUserManagement');
$router->add('GET', 'admin/api-settings', 'HomeController', 'adminApiSettings');

// --- Define POST routes ---
$router->add('POST', 'login', 'AuthController', 'login');
$router->add('POST', 'register', 'AuthController', 'register');
$router->add('POST', 'api/chat/send', 'Api\\ChatController', 'sendMessage');


// Dispatch the request
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
$route = trim(str_replace($base_path, '', $request_uri), '/');
$method = $_SERVER['REQUEST_METHOD'];

// A new Router class is needed to handle methods. I will create it.
// For now, I will modify the existing router to handle this.
$router->dispatch($method, $route);
