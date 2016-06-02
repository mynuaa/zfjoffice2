<?

/**
 * 注册、执行一个动作
 * Author: Rex
 */

class Action {
	// 已注册的动作列表
	private static $action_list = [];
	// 注册一个动作
	public static function register($action_name, $function, $privilege = null) {
		if (isset(self::$action_list[$action_name])) {
			die("动作 '{$action_name}' 已存在");
		}
		if ($privilege === null) {
			die("动作 '{$action_name}' 缺少权限设置");
		}
		if (!is_array($privilege)) {
			$privilege = [$privilege];
		}
		self::$action_list[$action_name] = [
			'function' => $function,
			'privilege' => $privilege
		];
	}
	// 执行一个动作
	public static function execute($action_name, $params) {
		if (!isset(self::$action_list[$action_name])) {
			die("动作 '{$action_name}' 不存在");
		}
		else if (!isset(self::$action_list[$action_name]['privilege'])) {
			die("动作 '{$action_name}' 没有正确地设置权限");
		}
		foreach (self::$action_list[$action_name]['privilege'] as $privilege) {
			if (!in_array($privilege, User::$privilege)) {
				return [
					'status' => 'error',
					'msg' => '权限不足'
				];
			}
		}
		$function = self::$action_list[$action_name]['function'];
		return $function($params);
	}
}
