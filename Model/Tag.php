<?php
App::uses('AppModel', 'Model');

class Tag extends AppModel
{
	public $displayField = 'name';
	public $order = ['Tag.name' => 'ASC'];
	public $belongsTo = ['User'];
	public $hasMany = [
		'Tagging' => [
			'dependent' => true,
			'exclusive' => true
		]
	];

	public function getListForModel($model)
	{
		return $this->find('list', [
			'joins' => [
				[
					'table' => 'taggings',
					'alias' => 'Tagging',
					'type' => 'INNER',
					'conditions' => [
						'Tag.id = Tagging.tag_id',
						'Tagging.model' => $model
					]
				]
			]
		]);
	}
}
