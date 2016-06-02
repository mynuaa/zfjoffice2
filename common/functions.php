<?

/**
 * 常用函数
 * Author: Rex
 */

// 注入页面刷新代码并结束程序
function reload_page() {
	exit('<script>location.reload()</script>');
}
// 创建UUID
function create_uuid($prefix = "") {
    $str = md5(uniqid(mt_rand(), true));
    $uuid  = substr($str,0,8) . '-';
    $uuid .= substr($str,8,4) . '-';
    $uuid .= substr($str,12,4) . '-';
    $uuid .= substr($str,16,4) . '-';
    $uuid .= substr($str,20,12);
    return $prefix . $uuid;
}
// 显示提示并终止程序
function alertAndDie($var) {
	die('<div id="content"><h2>' . $var . '</h2></div>');
}
// 弹框并跳转（默认为返回前一页面）
function alertAndJump($var = null, $url = null) {
	echo '<meta charset="utf-8"><script>';
	if ($var != null) echo 'alert("' . $var . '");';
	if ($url == null) echo 'window.history.go(-1);';
	else echo 'window.location.href="' . $url . '";';
	echo '</script>';
	die();
}
// 防止sql注入
function addslashes_deep($value) {
	return is_array($value) ? array_map('addslashes_deep', $value) : addslashes($value);
}
// 防止xss注入
function safe_html($str) {
	return htmlentities($str, ENT_QUOTES, 'UTF-8');
}
function encode($value) {
	if (empty($value)) return $value;
	else return is_array($value) ? array_map('encode', $value) : safe_html($value);
}
// 获取数据库中的配置信息
function get_setting($name) {
	$t = DB::getOne("SELECT `value` FROM `config` WHERE `name` = '$name'");
	return $t['value'];
}
// 设置数据库中的配置信息
function set_setting($name, $value) {
	DB::query("UPDATE `config` SET `value` = '$value' WHERE `name` = '$name'");
}
// RSA加密解密
function my_encrypt($str, $appid = '') {
	if ($appid != '') $appid .= '_';
	$public_key = openssl_pkey_get_public(file_get_contents(MYAUTH_CERT_PATH . "/{$appid}public_key.pem"));
	if (!openssl_public_encrypt($str, $encrypted, $public_key)) return false;
	return base64_encode($encrypted);
}
function my_decrypt($str, $appid = '') {
	if ($appid != '') $appid .= '_';
	$encrypted = base64_decode($str);
	$private_key = openssl_pkey_get_private(file_get_contents(MYAUTH_CERT_PATH . "/{$appid}private_key.pem"));
	if (!openssl_private_decrypt($encrypted, $str, $private_key)) return false;
	return $str;
}
// 生成短网址
function get_shortlink($origin_link, $insert_if_non_exist = false) {
	if ($result = DB::getOne("SELECT `short_link` FROM `short_link` WHERE `origin_link` = '{$origin_link}'", 'short_link')) return $result;
	do {
		$short_link = substr(sha1(time() . rand()), 0, 10);
	} while (DB::getOne("SELECT `short_link` FROM `short_link` WHERE `origin_link` = '{$short_link}'", 'short_link'));
	if ($insert_if_non_exist) DB::query("INSERT INTO `short_link` (`origin_link`, `short_link`) VALUES ('{$origin_link}', '{$short_link}')");
	return $short_link;
}
// 返回原始网址
function get_originlink($short_link) {
	return DB::getOne("SELECT `short_link` FROM `short_link` WHERE `short_link` = '{$short_link}'", 'short_link');
}
// 获取access_token
function access_token() {
	$token = get_setting('access_token');
	$expire = get_setting('access_token_expire');
	$now = strtotime(date('Y-m-d H:i:s'));
	if ($expire == '' || $now > $expire) {
		$result = file_get_contents('https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=' .WECHAT_APPID  . '&secret=' . WECHAT_APPSECRET);
		$result = json_decode($result, true);
		$token = $result['access_token'];
		$expire = $now + $result['expires_in'];
		set_setting('access_token', $token);
		set_setting('access_token_expire', $expire);
	}
	return $token;
}
