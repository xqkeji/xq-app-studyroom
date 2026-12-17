<?php
return [
	'form',
	'name'=>'login_form',
	'foot'=>'',
	[
		'template'=>'admin_login',
		'attr_class'=>'form-control',
		'attr_required'=>true,
		[
			'text',
			'name'=>'username',
			'var_icon'=>'bi bi-person-circle',
			'attr_placeholder'=>'è¯·è¾å¥å­¦å·',
		],
		[
			'password',
			'name'=>'password',
			'var_icon'=>'bi bi-key-fill',
			'attr_placeholder'=>'è¯·è¾å¥ç»å½å¯ç ',
		],
		[
			'@Captcha',
			'attr_placeholder'=>'验证码',
		],
		'csrf',
		[
			'submit',
			'template'=>'admin_login_btn',
			'name'=>'submit',
			'attr_value'=>'ç»å½',
			'attr_class'=>'btn btn-success'
		]
	],
];
