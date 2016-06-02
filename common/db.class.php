<?

/**
 * 使用mysqli实现的数据库查询类
 * Author: Rex
 */

class DB {
	// 数据库连接
	protected static $db = NULL;
	// 构造函数
	public static function connect($url, $username, $password, $database, $port = NULL) {
		self::$db = new mysqli($url, $username, $password, $database, $port);
		self::$db->set_charset("utf8");
		self::$db->query("SET time_zone='+8:00'");
	}
	// 最底层的查询函数，数据错误或语法错误均返回false
	public static function query($sql) {
		$result = self::$db->query($sql);
		if ($result === true) return true;
		else if ($result === false) die("<br>数据库查询错误\n语句：" . $sql . "<br>MySQL输出：" . self::$db->error);
		else if ($result->num_rows === 0) return false;
		return $result;
	}
	// 统计结果数量
	public static function count($sql) {
		$result = self::query($sql);
		return $result ? $result->num_rows : false;
	}
	// 获取一条记录
	public static function getOne($sql, $key = NULL) {
		$sql .= " LIMIT 1";
		$result = self::query($sql);
		if ($result) {
			$t = $result->fetch_assoc();
			return ($key === NULL) ? $t : $t[$key];
		}
		else return false;
	}
	// 获取全部记录
	public static function getAll($sql) {
		$return = array();
		$result = self::query($sql);
		if ($result === false) return $return;
		while ($row = $result->fetch_assoc())
			$return []= $row;
		return $return;
	}
	public static function prepare($sql) {
		return self::$db->prepare($sql);
	}
}
