<?

$DataFwbAction = function($params) {
	// 当日维修总数
	$sql = "SELECT COUNT(*)
		AS `dcnt`
		FROM `repair_record`
		WHERE `status` = 2
		AND YEAR(`end_time`) = YEAR(CURDATE())
		AND DATE(`end_time`) = CURDATE()";
	$day_cnt = DB::getOne($sql, 'dcnt');
	// 当月维修总数
	$sql = "SELECT COUNT(*)
		AS `mcnt`
		FROM `repair_record`
		WHERE `status` = 2
		AND YEAR(`end_time`) = YEAR(CURDATE())
		AND MONTH(`end_time`) = MONTH(CURDATE())";
	$month_cnt = DB::getOne($sql, 'mcnt');
	// 通过月份来判断是第几学期
	$year = date('Y');
	$month = date('m');
	if ($month >= 9 || $month == 1) {
		// 第一学期
		$date_range = "一";
		if ($month == 1) $year--;
		$sql = "SELECT COUNT(*)
			AS `scnt`
			FROM `repair_record`
			WHERE `status` = 2
			AND DATE(`end_time`) >= DATE('${year}-08-01')
			AND DATE(`end_time`) <= DATE(CONCAT(${year}+1,'-01-31'))";
	}
	else {
		// 第二学期
		$date_range = "二";
		$sql = "SELECT COUNT(*)
			AS `scnt`
			FROM `repair_record`
			WHERE `status` = 2
			AND DATE(`end_time`) >= DATE('${year}-02-01')
			AND DATE(`end_time`) <= DATE('${year}-07-30')";
	}
	// 学期维修总数
	$semester_cnt = DB::getOne($sql, 'scnt');
	// 人员信息
	$member = DB::getAll("SELECT *  FROM `user` WHERE `group` = " . GRP_FWB_MI . " OR `group` = " . GRP_FWB . " ORDER BY `group`");
	foreach ($member as &$row) {
		if ($date_range == "二")
			$sql_range = "DATE(`end_time`) >= DATE('${year}-02-01') AND DATE(`end_time`) <= DATE('${year}-07-30')";
		else
			$sql_range = "DATE(`end_time`) >= DATE('${year}-08-01') AND DATE(`end_time`) <= DATE(CONCAT(${year}+1,'-01-31'))";
		$sql = "SELECT COUNT(*) AS `cnt`, AVG(`grade`) AS `avg`
			FROM `repair_record`
			WHERE `fwb_name` = '${row['realname']}'
			AND `status` = 2
			AND " . $sql_range;
		$static = DB::getOne($sql);
		$row['cnt'] = $static['cnt'];
		$row['avg'] = sprintf("%.2f", $static['avg']);
	}
	return [
		'status' => 'ok',
		'msg' => '查询成功',
		'data' => [
			'cnt' => [
				'day_cnt' => $day_cnt,
				'month_cnt' => $month_cnt,
				'semester_cnt' => $semester_cnt
			],
			'member' => $member
		]
	];
};

Action::register('get', 'data.fwb', $DataFwbAction, []);
