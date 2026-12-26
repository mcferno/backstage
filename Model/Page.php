<?php

/**
 * Controls dynamic page content
 */
class Page extends AppModel
{
	public $validate = [
		'uri' => [
			'isUnique' => [
				'rule' => 'isUnique',
				'message' => 'Page URI is already in use.',
				'allowEmpty' => false
			]
		]
	];
}
