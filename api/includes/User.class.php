<?

/**
 * 办公系统的用户类
 * Author: Rex
 */

class User {
	public static $uid;
	public static $username;
	public static $group;
	public static $realname;
	public static $mobile;
	public static $privilege;
	public static function initialize() {
		if (isset($_SESSION['user'])) {
			self::$uid = $_SESSION['user']['uid'];
			self::$username = $_SESSION['user']['username'];
			self::$group = $_SESSION['user']['group'];
			self::$realname = $_SESSION['user']['realname'];
			self::$mobile = $_SESSION['user']['mobile'];
			self::$privilege = $_SESSION['user']['privilege'];
		}
		else {
			self::logout();
		}
	}
	public static function login($myauth_info) {
		// 通过向 sso 中传入 myauth_info 来获取用户的 uid
		$oauth = file_get_contents(CURL_HOST . "/sso/?page=oauth&access_token={$myauth_info}&uid");
		$oauth = json_decode($oauth, true);
		// 查找办公系统中是否有此用户
		$result = DB::getOne("SELECT * FROM `user` WHERE `user_id` = " . intval($oauth['uid']));
		if ($result) {
			self::$uid = $_SESSION['user']['uid'] = $result['user_id'];
			self::$username = $_SESSION['user']['username'] = $result['username'];
			self::$group = $_SESSION['user']['group'] = $result['group'];
			self::$realname = $_SESSION['user']['realname'] = $result['realname'];
			self::$mobile = $_SESSION['user']['mobile'] = $result['mobile'];
			self::$privilege = $_SESSION['user']['privilege'] = $GLOBALS['group'][$result['group']];
			return true;
		}
		else {
			self::logout();
			return false;
		}
	}
	public static function logout() {
		self::$uid = 0;
		self::$username = self::$group = self::$realname = self::$mobile = '';
		self::$privilege = [];
		session_destroy();
	}
}
