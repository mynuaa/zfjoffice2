<?

/**
 * 所有功能的主入口
 * Author: Rex
 */

// 获取根目录路径
define('ROOT_PATH', str_replace('common', '', str_replace('\\', '/', __DIR__)));
define('MYAUTH_CERT_PATH', ROOT_PATH . '/cert');

// 是否为本地调试
define('DEBUG', preg_match('/localhost/', $_SERVER['HTTP_HOST']));

if (defined('DEBUG')) {
	error_reporting(E_ALL);
	ini_set('display_errors', 1);
}

// 设置第三方域名
define('CURL_HOST', 'http://' . (DEBUG ? 'localhost' : 'my.nuaa.edu.cn'));

// 启动会话
session_start();

// 加载库文件
require_once ROOT_PATH . 'common/phpmailer/PHPMailerAutoload.php';
require_once ROOT_PATH . 'common/DB.class.php';
require_once ROOT_PATH . 'common/Counter.class.php';
require_once ROOT_PATH . 'common/defines.php';
require_once ROOT_PATH . 'common/functions.php';

// 对用户的请求进行过滤
$_GET = encode($_GET);
$_POST = encode($_POST);
$_COOKIE = encode($_COOKIE);
$_REQUEST = encode($_REQUEST);
$_GET = addslashes_deep($_GET);
$_POST = addslashes_deep($_POST);
$_COOKIE = addslashes_deep($_COOKIE);
$_REQUEST = addslashes_deep($_REQUEST);

// 初始化数据库
if (preg_match('/localhost/', $_SERVER['HTTP_HOST'])) {
	define('MYSQL_HOST', 'localhost');
	define('MYSQL_USER', 'rexskz');
	define('MYSQL_PASS', '2147483647');
	define('MYSQL_DB', 'app_zfjoffice');
	define('MYSQL_PORT', 3306);
}
else {
	define('MYSQL_HOST', getenv('OPENSHIFT_MYSQL_DB_HOST'));
	define('MYSQL_USER', getenv('OPENSHIFT_MYSQL_DB_USERNAME'));
	define('MYSQL_PASS', getenv('OPENSHIFT_MYSQL_DB_PASSWORD'));
	define('MYSQL_DB', 'app_zfjoffice');
	define('MYSQL_PORT', getenv('OPENSHIFT_MYSQL_DB_PORT'));
}
DB::connect(MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB, MYSQL_PORT);

// 初始化计数器
$GLOBALS['cnt'] = new Counter();

// 微信自动登录用
if (isset($_GET['debug'])) {
	$openid = 'TEST';
	$user = [
		'uid' => 0,
		'username' => 'TEST',
		'stu_num' => 'TEST'
	];
}
if (!isset($_GET['debug']) && defined('WECHATLOGIN')) {
	if (isset($_GET['code'])) {
		// 获取openid
		$result = file_get_contents("https://api.weixin.qq.com/sns/oauth2/access_token?appid=wxa04c7656484a07d2&secret=66fe85f09de7ce2fac6d11e075886686&code={$_GET['code']}&grant_type=authorization_code");
		$result = json_decode($result, true);
		if ($result['errcode'] == 40029) die('请点击微信号【南航纸飞机】的菜单进入本页面。');
		$openid = json_encode($result['openid']);
		$openid = preg_replace('/"/', '', $openid);
		// 处理绑定/登录
		$user = file_get_contents("http://my.nuaa.edu.cn/sso/?action=getuserbyopenid&openid=" . $openid);
		$user = json_decode($user, true);
	}
	else {
		// 跳到授权页面
		header('Location: https://open.weixin.qq.com/connect/oauth2/authorize?appid=wxa04c7656484a07d2&redirect_uri=' . rawurlencode("http://my.nuaa.edu.cn/office{$_SERVER['REQUEST_URI']}") . '&response_type=code&scope=snsapi_base&state=mynuaa#wechat_redirect');
	}
}
