<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once APP . '/models/UserModel.php';
require_once APP . '/models/BinModel.php';
require_once APP . '/models/Models.php';
require_once APP . '/controllers/Controllers.php';

$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$script = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$path   = ltrim(substr($uri, strlen($script)), '/') ?: 'dashboard';
$segs   = explode('/', trim($path, '/'));
$ctrl   = strtolower($segs[0] ?? 'dashboard');
$action = preg_replace('/[^a-zA-Z0-9_]/', '', $segs[1] ?? 'index');
$param  = $segs[2] ?? null;

$public = ['auth'];
if (!in_array($ctrl, $public) && !auth()) redirect('/auth/login');
if ($ctrl === 'auth' && in_array($action, ['login','register']) && auth()) redirect('/dashboard');

$class = ucfirst($ctrl) . 'Controller';
if (!class_exists($class)) { http_response_code(404); die("404 — not found"); }
$obj = new $class();
if (method_exists($obj, $action)) $obj->$action($param);
elseif (method_exists($obj, 'index')) $obj->index($action);
else { http_response_code(404); die("404 — action not found"); }