<?

/**
 * 注册、执行一个动作
 * Author: Rex
 */

class Action {
	// 已注册的动作列表
	private static $action_list = [];
	// 注册一个动作
	public static function register($method, $action_name, $function, $privilege = null) {
		if (!in_array($method, ['get', 'post', 'put', 'delete', 'patch'])) {
			die("方法 {$method} 不正确");
		}
		if (isset(self::$action_list[$action_name])) {
			die("动作 '{$action_name}' 已存在");
		}
		if ($privilege === null) {
			die("动作 '{$action_name}' 缺少权限设置");
		}
		if (!is_array($privilege)) {
			$privilege = [$privilege];
		}
		if (!isset(self::$action_list[$action_name])) {
			self::$action_list[$action_name] = [
				'get' => [],
				'post' => [],
				'put' => [],
				'delete' => [],
				'patch' => []
			];
		}
		self::$action_list[$action_name][$method] = [
			'function' => $function,
			'privilege' => $privilege
		];
	}
	// 执行一个动作
	public static function execute($action_name, $params) {
		$method = strtolower($_SERVER['REQUEST_METHOD']);
		if (!isset(self::$action_list[$action_name])) {
			die("动作 '{$action_name}' 不存在");
		}
		else if (count(self::$action_list[$action_name][$method]) === 0) {
			die("动作 '{$action_name}' 不支持 {$_SERVER['REQUEST_METHOD']} 方法");
		}
		else if (!isset(self::$action_list[$action_name][$method]['privilege'])) {
			die("动作 '{$action_name}' 没有正确地设置权限");
		}
		foreach (self::$action_list[$action_name][$method]['privilege'] as $privilege) {
			if (!in_array($privilege, User::$privilege)) {
				return [
					'status' => 'error',
					'msg' => '权限不足'
				];
			}
		}
		$function = self::$action_list[$action_name][$method]['function'];
		return $function($params);
	}
}
