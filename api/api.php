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
User::login();

header('Content-type: application/json');

$return = [];

if (file_exists("module/{$_GET['_module']}/{$_GET['_action']}.php")) {
	require_once "module/{$_GET['_module']}/{$_GET['_action']}.php";
	$params = $_GET;
	unset($params['_module']);
	unset($params['_action']);
	$return = Action::execute("{$_GET['_module']}.{$_GET['_action']}", $params);
}
else {
	$return = [
		'status' => 'error',
		'msg' => '没有此方法'
	];
}

echo json_encode($return, JSON_UNESCAPED_UNICODE);
