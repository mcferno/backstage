<?php
class Initial extends CakeMigration
{

/**
 * Migration description
 *
 * @var string
 */
	public $description = 'Initial database creation';

/**
 * Actions to be performed
 *
 * @var array $migration
 */
	public $migration = [
		'up' => [
			'create_table' => [
				'accounts' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'type' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 60, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'handle' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'profile_image' => ['type' => 'string', 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'data' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'active' => ['type' => 'boolean', 'null' => false, 'default' => '1'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'activities' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'model' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 25, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'foreign_key' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null, 'key' => 'index'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'model' => ['column' => ['model', 'foreign_key', 'user_id'], 'unique' => 0],
						'created' => ['column' => 'created', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'albums' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'cover_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'title' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 50, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'location' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 50, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'description' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'shared' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'assets' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'album_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'type' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 10, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'filename' => ['type' => 'string', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'ext' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 10, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'checksum' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 100, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null, 'key' => 'index'],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'fb_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
						'album_id' => ['column' => 'album_id', 'unique' => 0],
						'created' => ['column' => 'created', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'assets_contests' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'asset_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'contest_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'asset_id' => ['column' => 'asset_id', 'unique' => 0],
						'contest_id' => ['column' => 'contest_id', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'contests' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'asset_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'winning_asset_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'fb_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'message' => ['type' => 'text', 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
						'asset_id' => ['column' => 'asset_id', 'unique' => 0],
						'winning_asset_id' => ['column' => 'winning_asset_id', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'links' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'url' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 512, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'title' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 300, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'description' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'sticky' => ['type' => 'boolean', 'null' => false, 'default' => '0'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'messages' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'model' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 25, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'foreign_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null, 'key' => 'index'],
					'text' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
						'id' => ['column' => ['id', 'user_id'], 'unique' => 0],
						'model' => ['column' => ['model', 'foreign_id'], 'unique' => 0],
						'created' => ['column' => 'created', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'pages' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'title' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'content' => ['type' => 'text', 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'content_width' => ['type' => 'integer', 'null' => true, 'default' => null, 'unsigned' => false],
					'uri' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'uri' => ['column' => 'uri', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'taggings' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'tag_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'model' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 25, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'foreign_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'model' => ['column' => ['model', 'tag_id'], 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'tags' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'name' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'key' => 'index', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'name' => ['column' => 'name', 'unique' => 0],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'tokens' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'expires' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'foreign_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'type' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 25, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'token' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'tumblr' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'blog_name' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'tumblr_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 32, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'post_url' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'type' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 32, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'timestamp' => ['type' => 'integer', 'null' => false, 'default' => null, 'unsigned' => false],
					'text' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'source' => ['type' => 'text', 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'twitter' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created_at' => ['type' => 'integer', 'null' => false, 'default' => null, 'unsigned' => false],
					'text' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 200, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'source' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 128, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'truncated' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'in_reply_to_status_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'in_reply_to_user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'in_reply_to_screen_name' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'favorited' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'data' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'users' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'username' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 20, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'password' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 65, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'email' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 100, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'role' => ['type' => 'integer', 'null' => true, 'default' => null, 'length' => 4, 'unsigned' => false],
					'fb_target' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'last_login' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'last_seen' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'last_ack' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'last_update' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'session_key' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
				'videos' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary', 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'title' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 100, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'description' => ['type' => 'text', 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'filmed' => ['type' => 'date', 'null' => false, 'default' => null],
					'url' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 100, 'collate' => 'utf8_general_ci', 'charset' => 'utf8'],
					'mp4' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'webm' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'hd' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'duration' => ['type' => 'integer', 'null' => false, 'default' => null, 'length' => 6, 'unsigned' => false],
					'state' => ['type' => 'integer', 'null' => false, 'default' => null, 'length' => 2, 'unsigned' => false],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => ['charset' => 'utf8', 'collate' => 'utf8_general_ci', 'engine' => 'InnoDB'],
				],
			],
		],
		'down' => [
			'drop_table' => [
				'accounts', 'activities', 'albums', 'assets', 'assets_contests', 'contests', 'links', 'messages', 'pages', 'taggings', 'tags', 'tokens', 'tumblr', 'twitter', 'users', 'videos'
			],
		],
	];

/**
 * Before migration callback
 *
 * @param string $direction Direction of migration process (up or down)
 * @return bool Should process continue
 */
	public function before($direction)
	{
		return true;
	}

/**
 * After migration callback
 *
 * @param string $direction Direction of migration process (up or down)
 * @return bool Should process continue
 */
	public function after($direction)
	{
		if ($direction === 'up') {
			$dispatcher = new ShellDispatcher('admin_create', false);
			$dispatcher->dispatch();
		}
		return true;
	}
}
