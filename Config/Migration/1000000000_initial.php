<?php
class Initial extends CakeMigration
{
	/**
	 * Default settings for every table. String columns inherit the charset and collation.
	 */
	const TABLE_DEFAULTS = ['charset' => 'utf8mb4', 'collate' => 'utf8mb4_unicode_ci', 'engine' => 'InnoDB'];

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
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'type' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 60],
					'handle' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64],
					'profile_image' => ['type' => 'string', 'null' => true, 'default' => null],
					'data' => ['type' => 'text', 'null' => false, 'default' => null],
					'active' => ['type' => 'boolean', 'null' => false, 'default' => '1'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'activities' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'model' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 25, 'key' => 'index'],
					'foreign_key' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null, 'key' => 'index'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'model' => ['column' => ['model', 'foreign_key', 'user_id'], 'unique' => 0],
						'created' => ['column' => 'created', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'albums' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index'],
					'cover_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'title' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 50],
					'location' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 50],
					'description' => ['type' => 'text', 'null' => false, 'default' => null],
					'shared' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'assets' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index'],
					'album_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index'],
					'type' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 10],
					'filename' => ['type' => 'string', 'null' => false, 'default' => null],
					'ext' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 10],
					'checksum' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 100],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null, 'key' => 'index'],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'fb_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
						'album_id' => ['column' => 'album_id', 'unique' => 0],
						'created' => ['column' => 'created', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'assets_contests' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'asset_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index'],
					'contest_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'asset_id' => ['column' => 'asset_id', 'unique' => 0],
						'contest_id' => ['column' => 'contest_id', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'contests' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index'],
					'asset_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index'],
					'winning_asset_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36, 'key' => 'index'],
					'fb_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50],
					'message' => ['type' => 'text', 'null' => true, 'default' => null],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
						'asset_id' => ['column' => 'asset_id', 'unique' => 0],
						'winning_asset_id' => ['column' => 'winning_asset_id', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'links' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index'],
					'url' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 512],
					'title' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 300],
					'description' => ['type' => 'text', 'null' => false, 'default' => null],
					'sticky' => ['type' => 'boolean', 'null' => false, 'default' => '0'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'messages' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'model' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 25, 'key' => 'index'],
					'foreign_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'index'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null, 'key' => 'index'],
					'text' => ['type' => 'text', 'null' => false, 'default' => null],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'user_id' => ['column' => 'user_id', 'unique' => 0],
						'id' => ['column' => ['id', 'user_id'], 'unique' => 0],
						'model' => ['column' => ['model', 'foreign_id'], 'unique' => 0],
						'created' => ['column' => 'created', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'pages' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'title' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50],
					'content' => ['type' => 'text', 'null' => true, 'default' => null],
					'content_width' => ['type' => 'integer', 'null' => true, 'default' => null, 'unsigned' => false],
					'uri' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'key' => 'index'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'uri' => ['column' => 'uri', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'taggings' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36],
					'tag_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36],
					'model' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 25, 'key' => 'index'],
					'foreign_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'model' => ['column' => ['model', 'tag_id'], 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'tags' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36],
					'name' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'key' => 'index'],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
						'name' => ['column' => 'name', 'unique' => 0],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'tokens' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'expires' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'foreign_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36],
					'type' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 25],
					'token' => ['type' => 'text', 'null' => false, 'default' => null],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'tumblr' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'blog_name' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64],
					'tumblr_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 32],
					'post_url' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64],
					'type' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 32],
					'timestamp' => ['type' => 'integer', 'null' => false, 'default' => null, 'unsigned' => false],
					'text' => ['type' => 'text', 'null' => false, 'default' => null],
					'source' => ['type' => 'text', 'null' => true, 'default' => null],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'twitter' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created_at' => ['type' => 'integer', 'null' => false, 'default' => null, 'unsigned' => false],
					'text' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 200],
					'source' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 128],
					'truncated' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'in_reply_to_status_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64],
					'in_reply_to_user_id' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64],
					'in_reply_to_screen_name' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64],
					'favorited' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 64],
					'data' => ['type' => 'text', 'null' => false, 'default' => null],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'users' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'username' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 20],
					'password' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 65],
					'email' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 100],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'role' => ['type' => 'integer', 'null' => true, 'default' => null, 'length' => 4, 'unsigned' => false],
					'fb_target' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 64],
					'last_login' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'last_seen' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'last_ack' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'last_update' => ['type' => 'datetime', 'null' => true, 'default' => null],
					'session_key' => ['type' => 'string', 'null' => true, 'default' => null, 'length' => 36],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
				],
				'videos' => [
					'id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36, 'key' => 'primary'],
					'created' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'modified' => ['type' => 'datetime', 'null' => false, 'default' => null],
					'user_id' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 36],
					'title' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 100],
					'description' => ['type' => 'text', 'null' => false, 'default' => null],
					'filmed' => ['type' => 'date', 'null' => false, 'default' => null],
					'url' => ['type' => 'string', 'null' => false, 'default' => null, 'length' => 100],
					'mp4' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'webm' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'hd' => ['type' => 'boolean', 'null' => false, 'default' => null],
					'duration' => ['type' => 'integer', 'null' => false, 'default' => null, 'length' => 6, 'unsigned' => false],
					'state' => ['type' => 'integer', 'null' => false, 'default' => null, 'length' => 2, 'unsigned' => false],
					'indexes' => [
						'PRIMARY' => ['column' => 'id', 'unique' => 1],
					],
					'tableParameters' => self::TABLE_DEFAULTS,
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
