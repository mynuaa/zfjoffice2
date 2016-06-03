<?

$UserLoginAction = function($params) {
	if (User::login($params['myauth_info'])) {
		return [
			'status' => 'ok',
			'msg' => '登录成功',
			'user' => [
				'uid' => User::$uid,
				'username' => User::$username,
				'group' => User::$group,
				'realname' => User::$realname,
				'mobile' => User::$mobile,
				'privilege' => User::$privilege,
			]
		];
	}
	else {
		return [
			'status' => 'error',
			'msg' => '办公系统中无此用户'
		];
	}
};

Action::register('post', 'user.login', $UserLoginAction, []);
