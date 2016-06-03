<?

$DataWechatAction = function($params) {
	$tot = DB::getOne("SELECT COUNT(*) AS `cnt` FROM `user`", 'cnt');
	$adm = DB::getOne("SELECT COUNT(*) AS `cnt` FROM `user` WHERE `group` = " . GRP_ADMIN, 'cnt');
	$fwb = DB::getOne("SELECT COUNT(*) AS `cnt` FROM `user` WHERE `group` = " . GRP_FWB_MI . " OR `group` = " . GRP_FWB, 'cnt');
	$msb = DB::getOne("SELECT COUNT(*) AS `cnt` FROM `user` WHERE `group` = " . GRP_MSB_MI . " OR `group` = " . GRP_MSB, 'cnt');
	$xcb = DB::getOne("SELECT COUNT(*) AS `cnt` FROM `user` WHERE `group` = " . GRP_XCB_MI . " OR `group` = " . GRP_XCB, 'cnt');
	return [
		'status' => 'ok',
		'msg' => '查询成功',
		'data' => [
			'total' => $tot,
			'admin' => $adm,
			'fwb' => $fwb,
			'msb' => $msb,
			'xcb' => $xcb,
		]
	];
};

Action::register('get', 'data.wechat', $DataWechatAction, []);
