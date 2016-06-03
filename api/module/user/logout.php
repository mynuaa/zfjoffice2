<?

$UserLogoutAction = function($params) {
	User::logout();
	return [
		'status' => 'ok',
		'msg' => '注销成功'
	];
};

Action::register('get', 'user.logout', $UserLogoutAction, []);
