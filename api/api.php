<?

/**
 * 办公系统 API 的主入口
 * Author: Rex
 */

define('ZFJ', 1);

require_once '../common/init.inc.php';
require_once 'includes/User.class.php';
require_once 'includes/Action.class.php';

// 获取用户登录信息
User::initialize();

$return = [];

if (file_exists("module/{$_GET['_module']}/{$_GET['_action']}.php")) {
	require_once "module/{$_GET['_module']}/{$_GET['_action']}.php";
	$content = file_get_contents('php://input');
	$content = json_decode($content, true);
	$params = $_GET;
	unset($params['_module']);
	unset($params['_action']);
	if (strtolower($_SERVER['REQUEST_METHOD']) == 'post') {
		foreach ($content as $key => $value) {
			$params[$key] = $value;
		}
	}
	$return = Action::execute("{$_GET['_module']}.{$_GET['_action']}", $params);
}
else {
	$return = [
		'status' => 'error',
		'msg' => '没有此方法'
	];
}

header('Content-type: application/json');
echo json_encode($return, JSON_UNESCAPED_UNICODE);
