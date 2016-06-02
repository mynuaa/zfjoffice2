<?

/**
 * 全部常量的定义
 * Author: Rex
 */

// 微信设置
define('WECHAT_OPENID', 'gh_27a4dc76bbc0');
define('WECHAT_APPID', 'wxa04c7656484a07d2');
define('WECHAT_APPSECRET', '66fe85f09de7ce2fac6d11e075886686');

// 应用相关
define('APPID', 'zfjoffice');
define('APPSECRET', '123123');

// 图灵机器人appid
define('TBOT_APPID', 'ac26e41bbd490652d7875c96ec55447e');
define('TBOT_URL', 'http://www.tuling123.com/openapi/api?key=' . TBOT_APPID);

// 用户组
define('GRP_CREATOR', 1);
define('GRP_OLD', 2);
define('GRP_ADMIN', 11);
define('GRP_FWB_MI', 21);
define('GRP_MSB_MI', 22);
define('GRP_WGB_MI', 23);
define('GRP_XCB_MI', 24);
define('GRP_FWB', 31);
define('GRP_MSB', 32);
define('GRP_WGB', 33);
define('GRP_XCB', 34);
define('GRP_NORMAL', 100);

// 权限数组
$GLOBALS['group'] = [
	GRP_CREATOR => [
		'title' => '管理主页',
		'name' => '系统管理员',
		'default' => 'data',
		'privilege' => [],
		'page' => ['data', 'repair', 'knowledge', 'member', 'material', 'messageBoard', 'exam', 'settings']
	],
	GRP_ADMIN => [
		'title' => '管理主页',
		'name' => '管委会成员',
		'default' => 'data',
		'privilege' => [],
		'page' => ['data', 'repair', 'knowledge', 'member', 'material', 'messageBoard', 'settings']
	],
	GRP_FWB_MI => [
		'title' => '服务部',
		'name' => '服务部部长',
		'default' => 'repair',
		'privilege' => [],
		'page' => ['data', 'repair', 'knowledge', 'settings']
	],
	GRP_MSB_MI => [
		'title' => '秘书部',
		'name' => '秘书部部长',
		'default' => 'data',
		'privilege' => [],
		'page' => ['data', 'repair', 'knowledge', 'member', 'material','settings']
	],
	GRP_WGB_MI => [
		'title' => '网管部',
		'name' => '网管部部长',
		'default' => 'settings',
		'privilege' => [],
		'page' => ['settings']
	],
	GRP_XCB_MI => [
		'title' => '宣传部',
		'name' => '宣传部部长',
		'default' => 'messageBoard',
		'privilege' => [],
		'page' => ['data', 'messageBoard']
	],
	GRP_FWB => [
		'title' => '服务部',
		'name' => '服务部干事',
		'default' => 'repair',
		'privilege' => [],
		'page' => ['user', 'repair', 'knowledge']
	],
	GRP_MSB => [
		'title' => '秘书部',
		'name' => '秘书部干事',
		'default' => 'user',
		'privilege' => [],
		'page' => ['user', 'repair', 'knowledge', 'member', 'material']
	],
	GRP_WGB => [
		'title' => '网管部',
		'name' => '网管部干事',
		'default' => 'settings',
		'privilege' => [],
		'page' => ['settings']
	],
	GRP_XCB => [
		'title' => '宣传部',
		'name' => '宣传部干事',
		'default' => 'messageBoard',
		'privilege' => [],
		'page' => ['data', 'messageBoard']
	]
];

// 页面及其中文名称
$GLOBALS['pagename'] = [
	'data' => '统计',
	'user' => '个人',
	'repair' => '维修',
	'knowledge' => '知识库',
	'member' => '成员',
	'material' => '物资',
	'sign' => '签到',
	'joinus' => '招新',
	'messageBoard' => '客服',
	'exam' => '答题',
	'settings' => '设置'
];

// 导航栏的font-awesome图标
$GLOBALS['navicon'] = [
	'data' => 'line-chart',
	'user' => 'user',
	'repair' => 'wrench',
	'knowledge' => 'database',
	'member' => 'users',
	'material' => 'tv',
	'sign' => 'pencil-square-o',
	'joinus' => 'user-plus',
	'messageBoard' => 'comments-o',
	'exam' => 'graduation-cap',
	'settings' => 'cog'
];