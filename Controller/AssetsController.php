<?php
App::uses('Folder', 'Utility');

/**
 * Handles all tasks related to manipulation and management a user's site assets
 *
 * @property Asset $Asset
 * @property Album $Album
 * @property User $User
 */
class AssetsController extends AppController
{
	public $uses = ['Asset', 'Album'];

	public $components = [
		'Upload' => [
			'mimeTypes' => ['image/png', 'image/jpeg', 'image/gif'],
			'fileExtensions' => ['png', 'jpg', 'jpeg', 'gif']
		]
	];

	public $paginate = [
		'Asset' => [
			'order' => 'Asset.created DESC',
			'limit' => 40,
			'maxLimit' => 1000
		],
		'Album' => [
			'contain' => [
				'Cover', 'DefaultCover', 'AssetCount', 'User'
			],
			'order' => 'Album.created DESC',
			'limit' => 10
		]
	];

	public function adminBeforeFilter()
	{
		if ($this->RequestHandler->isMobile()) {
			$this->paginate['Asset']['limit'] = Configure::read('Site.Images.perPageMobile');
		} else {
			$this->paginate['Asset']['limit'] = Configure::read('Site.Images.perPage');
		}

		parent::adminBeforeFilter();
	}

	public function adminBeforeRender()
	{
		parent::adminBeforeRender();

		$model = $this->modelClass;
		if (isset($this->request->params['paging'])) {
			$models = array_keys($this->request->params['paging']);
			$model = reset($models);
		}

		$page_limits = [
			$this->paginate[$model]['limit'],
			$this->paginate[$model]['limit'] * 2,
			$this->paginate[$model]['limit'] * 4,
		];

		if ($model === 'Asset') {
			$page_limits[] = $this->paginate[$model]['maxLimit'];
		}

		if ($this->RequestHandler->isMobile()) {
			$page_limits = [$this->paginate[$model]['limit'], $this->paginate[$model]['limit'] * 2, $this->paginate[$model]['limit'] * 3];
		}

		$this->set('page_limits', $page_limits);
	}

	/**
	 * Personalized asset index (for the current user)
	 */
	public function admin_index()
	{
		if (isset($this->request->params['named']['album'])) {

			// non existent album
			$this->Asset->Album->id = $this->request->params['named']['album'];
			if (!$this->Asset->Album->exists()) {
				$this->redirect(['action' => $this->action]);
			}

			// if not viewing a personal album, send users to the group album view
			if (!$this->Asset->Album->isOwner($this->Auth->user('id'), $this->request->params['named']['album'])) {
				$this->redirect(['action' => 'users', 'album' => $this->request->params['named']['album']]);
			}

		}

		$this->defaultPagination();
		$tag_conditions = isset($this->paginate['Asset']['conditions']) ? $this->paginate['Asset']['conditions'] : [];

		// pull recent albums if we're not currently viewing one
		if (!isset($this->request->params['named']['album'])) {
			$albums = $this->Asset->Album->find('all', [
				'contain' => [
					'Cover', 'DefaultCover', 'AssetCount',
					'Asset' => [
						'limit' => Configure::read('Site.Images.albumPreviews')
					]
				],
				'conditions' => [
					'Album.user_id' => $this->Auth->user('id')
				],
				'limit' => Configure::read('Site.Images.recentAlbums'),
				'order' => 'Album.modified DESC'
			]);
			$this->set('albums', $albums);

			$tag_conditions['Asset.user_id'] = $this->Auth->user('id');
			$this->paginate['Asset']['conditions']['Asset.user_id'] = $this->Auth->user('id');
		} else {
			$tag_conditions['Asset.album_id'] = $this->request->params['named']['album'];
		}

		$this->set('images', $this->paginate('Asset'));
		$this->set('tag_tally', $this->Asset->getTagTally($tag_conditions));
		$this->set('album_count', $this->Asset->Album->find('count', ['conditions' => ['user_id' => $this->Auth->user('id')]]));
		$this->set('image_total', $this->Asset->find('count', ['conditions' => ['user_id' => $this->Auth->user('id')]]));
	}

	public function admin_albums()
	{
		$this->defaultPagination();
		$this->paginate['Album']['contain']['Asset'] = ['limit' => Configure::read('Site.Images.albumPreviews')];
		$this->paginate['Album']['contain']['Asset']['order'] = 'created ASC';
		$this->set('albums', $this->paginate('Album'));
		$this->set('users', $this->Asset->User->find('list'));
	}

	/**
	 * Personalized asset index (for a specific user)
	 */
	public function admin_user($user_id = null)
	{
		if (empty($user_id)) {
			$this->redirect('admin_users');
		}
		if (Access::isOwner($user_id)) {
			$this->redirect(['action' => 'admin_index']);
		}
		$this->paginate['Asset']['conditions']['Asset.user_id'] = $user_id;

		$this->defaultPagination();
		$this->set('tag_tally', $this->Asset->getTagTally(['Asset.user_id' => $user_id]));
		$this->set('user', $this->Asset->User->findById($user_id));
		$this->set('images', $this->paginate('Asset'));
		$this->set('image_total', $this->Asset->find('count', ['conditions' => ['user_id' => $user_id]]));
	}

	/**
	 * Assets and Albums from all users. Lists images, optionally groups by Album
	 */
	public function admin_users()
	{
		// if viewing a personal album, send the user to their album page
		if (isset($this->request->params['named']['album'])) {

			// non existent album
			$this->Asset->Album->id = $this->request->params['named']['album'];
			if (!$this->Asset->Album->exists()) {
				$this->redirect(['action' => 'albums']);
			}

			if ($this->Asset->Album->isOwner($this->Auth->user('id'), $this->request->params['named']['album'])) {
				$this->redirect(['action' => 'index', 'album' => $this->request->params['named']['album']]);
			}
		}

		$this->paginate['Asset']['contain'][] = 'User';
		$this->defaultPagination();

		// filter tags by the existing pagination filters, except tags themselves
		$tag_conditions = isset($this->paginate['Asset']['conditions']) ? $this->paginate['Asset']['conditions'] : [];
		unset($tag_conditions['Tagging.tag_id']);
		$this->set('tag_tally', $this->Asset->getTagTally($tag_conditions));

		$this->set('images', $this->paginate('Asset'));
		$this->set('image_total', $this->Asset->find('count'));
		$this->set('contributingUsers', $this->Asset->getContributingUsers());
	}

	/**
	 * Generic pagination augmentation based on the existence of specific URL flag
	 *
	 * @param array $options Pagination overrides
	 */
	protected function defaultPagination($options = [])
	{
		// images with a specific tag
		$tag_filter = isset($options['tag']) ? $options['tag'] : (isset($this->request->params['named']['tag']) ? $this->request->params['named']['tag'] : false);
		if ($tag_filter) {
			$tag = $this->Asset->Tag->findById($tag_filter);
			$this->set('tag', $tag);

			$this->paginate['Asset']['joins'][] = [
				'alias' => 'Tagging',
				'type' => 'INNER',
				'table' => 'taggings',
				'conditions' => [
					'Asset.id = Tagging.foreign_id',
					'Tagging.model' => 'Asset'
				]
			];
			$this->paginate['Asset']['group'] = 'Asset.id';
			$this->paginate['Asset']['conditions']['Tagging.tag_id'] = $tag['Tag']['id'];
		}

		// images of a specific type
		$type_filter = isset($options['type']) ? $options['type'] : (isset($this->request->params['named']['type']) ? $this->request->params['named']['type'] : false);
		if ($type_filter) {

			// special type converted to multiple types
			if ($type_filter == 'Meme-Templates') {
				if (isset($this->paginate['Asset']['conditions'])) {
					$this->paginate['Asset']['conditions'] = array_merge($this->paginate['Asset']['conditions'], $this->Asset->getCleanImageConditions());
				} else {
					$this->paginate['Asset']['conditions'] = $this->Asset->getCleanImageConditions();
				}
			} elseif ($type_filter == 'Meme') {
				$this->paginate['Asset']['conditions']['Asset.type'] = ['Meme', 'Contest'];
			// standard single type lookup
			} else {
				$this->paginate['Asset']['conditions']['Asset.type'] = $type_filter;
			}
		}

		// images belonging to an album
		$album_filter = isset($options['album']) ? $options['album'] : (isset($this->request->params['named']['album']) ? $this->request->params['named']['album'] : false);
		if ($album_filter) {
			$album = $this->Asset->Album->find('first', [
				'contain' => ['User', 'AssetCount'],
				'conditions' => [
					'Album.id' => $album_filter,
					'OR' => [
						'Album.user_id' => $this->Session->read('Auth.User.id'),
						'Album.shared' => true
					]
				]
			]);
			if (!empty($album)) {
				$this->set('album', $album);
				$this->set('upload_album', $album['Album']);
				$this->request->data = $album;
				$this->paginate['Asset']['conditions']['Asset.album_id'] = $album_filter;
				$this->paginate['Asset']['order'] = 'Asset.created ASC';
			}
		}

		// images belonging to a specific user
		$user_filter = isset($options['user']) ? $options['user'] : (isset($this->request->params['named']['user']) ? $this->request->params['named']['user'] : false);
		if ($user_filter) {
			$this->paginate['Asset']['conditions']['Asset.user_id'] = $user_filter;
			$this->paginate['Album']['conditions']['Album.user_id'] = $user_filter;
		}
	}

	/**
	 * Obtains Meme Generator-ready images via AJAX.
	 */
	public function admin_find()
	{
		$response = [];

		$this->paginate['Asset']['fields'] = ['id', 'user_id', 'filename'];
		$this->paginate['Asset']['conditions'] = $this->Asset->getCleanImageConditions();
		$this->defaultPagination();

		$response['images'] = $this->paginate('Asset');
		$response['page'] = $this->request->params['paging']['Asset']['page'];
		$response['max_page'] = $this->request->params['paging']['Asset']['pageCount'];

		$this->set($response);
		$this->set('_serialize', array_keys($response));
	}

	/**
	 * Saves ajax posted image data
	 */
	public function admin_save()
	{
		$response = ['image_saved' => false];

		// process upload
		if (!empty($this->request->data['image'])) {

			$type = (!empty($this->request->data['type'])) ? $this->request->data['type'] : 'Meme';
			$status = $this->Asset->saveEncodedImage($this->request->data['image'], $this->Auth->user('id'), $type);

			if ($status === true) {
				$asset_id = $this->Asset->id;
				$response['image_saved'] = true;
				$response['asset_id'] = $asset_id;

				// if a Contest entry, set the association
				if ($type == 'Contest' && !empty($this->request->data['contestId'])) {
					ClassRegistry::init('AssetsContest')->save([
						'asset_id' => $asset_id,
						'contest_id' => $this->request->data['contestId']
					]);

					// post this addition to the original thread
					if ($this->Session->check('Auth.User.fb_target') && $this->User->hasFacebookAccess()) {
						$contest = $this->Asset->Contest->findById($this->request->data['contestId']);

						if (!empty($contest['Contest']['fb_id'])) {
							$asset_path = $this->Asset->getPath($asset_id);

							$result = $this->User->facebookApiCall(
								"/{$contest['Contest']['fb_id']}/comments",
								'POST',
								[
									'message' => Router::url('/', true) . IMAGES_URL . $asset_path
								]
							);

							if (!empty($result['id'])) {
								$this->Asset->id = $asset_id;
								$this->Asset->saveField('fb_id', $result['id']);
							}
						}
					}

					$response['view_url'] = Router::url(['controller' => 'contests', 'action' => 'view', $this->request->data['contestId'], 'page' => 1], true);
				} else {
					$response['view_url'] = Router::url(['controller' => 'assets', 'action' => 'view', $this->Asset->id], true);
				}
			}
		}

		$this->set($response);
		$this->set('_serialize', array_keys($response));
	}

	/**
	 * Saves single file uploads
	 */
	public function admin_upload()
	{
		$redirect = false;
		$message = false;
		$error = false;
		$batch = false;
		if ($this->request->is('post') || $this->request->is('put')) {

			// base file path of the eventual new image original
			$new_file = $this->Asset->getFolderPath($this->Auth->user('id')) . 'full' . DS;
			if (!file_exists($new_file)) {
				$dir = new Folder($new_file, true, 0755);
			}

			$options = [];
			if (!empty($this->request->data['Asset']['album_id'])) {
				$options['album_id'] = $this->request->data['Asset']['album_id'];
			}

			$batch = !empty($this->request->data['batchSize'])
				&& intval($this->request->data['batchSize']) > 1;

			// file upload
			if (!empty($this->request->data['Asset']['image']['name'])) {

				$valid = $this->Upload->isValidUpload($this->request->data['Asset']['image']);

				if ($valid === true) {
					$save = $this->Asset->saveImage($this->request->data['Asset']['image']['tmp_name'], $this->Auth->user('id'), 'Upload', $options);

					// save is the new model ID
					if ($save !== false) {

						$new_file .= $save . '.' . $this->Upload->getExtension($this->request->data['Asset']['image']['name']);
						move_uploaded_file($this->request->data['Asset']['image']['tmp_name'], $new_file);

						$message = 'The image has been uploaded successfully!';
						$redirect = ['action' => 'view', $save];

					} else {
						$message = 'Image processing has failed, please try again.';
						$error = true;
					}

				} else {
					$message = $valid;
					$error = true;
				}

			// URL grab
			} else {
				$valid = $this->Upload->isValidURL($this->request->data['Asset']['url']);

				if ($valid === true) {
					$file = $this->Upload->saveURLtoFile($this->request->data['Asset']['url']);

					if ($file !== false) {
						$asset_id = $this->Asset->saveImage($file, $this->Auth->user('id'), 'URLgrab', $options);

						if ($asset_id !== false) {
							$new_file .= $asset_id . '.' . $this->Upload->getExtension($this->request->data['Asset']['url']);
							rename($file, $new_file);

							$message = 'The image has been downloaded successfully!';
							$redirect = ['action' => 'view', $asset_id];
						} else {
							$message = 'Image processing has failed, please try again.';
							$error = true;
						}

					} else {
						$message = 'The URL could not be downloaded, please try again.';
						$error = true;
					}

				} else {
					$message = $valid;
					$error = true;
				}
			}
		}

		if ($this->request->is('ajax')) {
			if ($redirect) {
				$redirect = Router::url($redirect);
			}
			$response = compact('error', 'redirect', 'message');
			$this->set($response);
			$this->set('_serialize', array_keys($response));

			// JS redirect will reveal this message
			if ($error === false && !$batch) {
				$this->Flash->success($message);
			}
			return;
		}

		if ($error === false) {
			$this->Flash->success($message);
		} else {
			$this->Flash->error($message);
		}
		$redirect = ($redirect) ? $redirect : ['action' => 'index'];
		$this->redirect($redirect);
	}

	/**
	 * View an individual asset
	 *
	 * @param string $id Primary key of the desired asset
	 */
	public function admin_view($id = null)
	{
		$asset = $this->Asset->find('first', [
			'contain' => [
				'User', 'Tag', 'ContestEntry',
				'Album' => [
					'conditions' => [
						'OR' => [
							'Album.user_id' => $this->Auth->user('id'),
							'Album.shared' => true
						]
					]
				],
				'Contest' => [
					'conditions' => [
						'winning_asset_id IS NULL'
					]
				]
			],
			'conditions' => [
				'Asset.id' => $id
			]
		]);

		// photo belongs to an album, fetch related photos
		if (!empty($asset['Album'])) {
			$this->paginate['Asset']['limit'] = 3;
			$this->paginate['Asset']['order'] = 'created ASC';

			$this->defaultPagination(['album' => $asset['Album']['id']]);

			$album_offset = $this->Asset->find('count', [
				'conditions' => [
					'album_id' => $asset['Album']['id'],
					'created <' => $asset['Asset']['created']
				]
			]);
			$this->paginate['Asset']['offset'] = ($album_offset > 0) ? $album_offset - 1 : $album_offset;
			$this->set('album_offset', $album_offset);
			$this->set('album_images', $this->paginate('Asset'));
		}

		if (empty($asset)) {
			$this->Flash->error('Image could not be found.');
			$this->redirect($this->referer('index'));
		}

		$this->request->data = $asset;

		$this->set('asset', $asset);
		$this->set('types', $this->Asset->getTypes());
		$this->set('tags', array_values($this->Asset->Tag->getListForModel('Asset')));
		$this->set('albums', $this->Asset->Album->getUserList($this->Session->read('Auth.User.id')));
		$this->request->data['Tagging']['tags'] = implode(',', Hash::extract($this->request->data['Tag'], '{n}.name'));
	}

	/**
	 * Crops an existing image, saving it as a new image by the user who initiated
	 * the crop.
	 */
	public function admin_crop()
	{
		$response = [
			'status' => 'failed'
		];

		if (!empty($this->data['image_id'])) {

			$this->Asset->id = $this->data['image_id'];
			if ($this->Asset->exists()) {
				$asset = $this->Asset->read();
				$image_path = IMAGES . $this->Asset->getPath($this->Asset->id);

				$status = $this->Asset->saveImage($image_path, $this->Auth->user('id'), 'Crop', ['crop' => $this->data['coords']]);
				if ($status) {
					$this->Flash->success('The image has been cropped and saved.');
					$response['status'] = 'success';
					$response['redirect'] = Router::url(['controller' => 'assets', 'action' => 'view', $this->Asset->id]);
				}
			}
		}

		$this->set($response);
		$this->set('_serialize', array_keys($response));
	}

	/**
	 * Posts an image as a comment to the Group Chat, and visit the Chat.
	 * Utility shortcut.
	 */
	public function admin_chat_post($id = null)
	{
		$this->Asset->id = $id;

		if (!empty($id) && $this->Asset->exists()) {
			$url = Router::url('/' . IMAGES_URL . $this->Asset->getPath($id), true);
			ClassRegistry::init('Message')->save([
				'model' => 'Chat',
				'user_id' => $this->Auth->user('id'),
				'text' => $url
			]);
			$this->redirect(['controller' => 'users', 'action' => 'group_chat']);
		}
		$this->redirect($this->referer(['controller' => 'users', 'action' => 'group_chat']));
	}

	/**
	 * Posts a single image to a specific Facebook group
	 *
	 * @param string $id Primary key of the actionable asset
	 */
	public function admin_post($id = null)
	{
		$asset = $this->Asset->hasAny([
			'Asset.id' => $id
		]);

		// only users who are cleared for fb integration can continue
		if ($asset !== true || $this->Session->check('Auth.User.fb_target') === false) {
			$this->Flash->error('Sorry, you can’t post this image at this time.');
			$this->redirect($this->referer(['action' => 'index']));
		}

		$fbSDK = $this->User->getFacebookObject();

		// verify active FB user session
		if ($fbSDK->getUser()) {

			$imagePost = $this->Asset->castToFacebook($id);

			// attach optional message
			if (!empty($this->request->query['message'])) {
				$imagePost['message'] = $this->request->query['message'];
			}

			$endpoint = '/' . $this->Session->read('Auth.User.fb_target') . '/photos';
			try {
				// post to the api (upload)
				$fbSDK->setFileUploadSupport(true);
				$res = $fbSDK->api($endpoint, 'POST', $imagePost);

				// post was successful, record the id for reference
				if (!empty($res['id'])) {
					$this->Asset->id = $id;
					$this->Asset->saveField('fb_id', $res['id']);

					$this->Flash->success('This image has been posted to Facebook.');
					$this->redirect($this->referer(['action' => 'view', $id]));
				}
			} catch (FacebookApiException $e) {
				$this->log("FB API post image Exception for {$endpoint}");
				$this->log($e->getType());
				$this->log($e->getMessage());
			}

			$this->Flash->error('An error occurred while attempting to post to Facebook.');
			$this->redirect($this->referer(['action' => 'view', $id]));
		}

		$redirectParams = [
			'action' => 'post', $id
		];
		if (!empty($this->request->query['message'])) {
			$redirectParams['?'] = ['message' => $this->request->query['message']];
		}

		// send the user away to authenticate
		$login_params = [
			'scope' => $this->User->getFacebookPermissions(),
			'redirect_uri' => Router::url($redirectParams, true)
		];

		$this->redirect($fbSDK->getLoginUrl($login_params));
	}

	public function admin_edit($id)
	{
		if (!empty($this->request->data)) {
			if ($this->Asset->save($this->request->data, false)) {
				$this->Flash->success('The image has been updated.');
			} else {
				$this->Flash->error('An error occured while saving. Please try again.');
			}
		}
		$this->redirect($this->referer(['action' => 'admin_view', $id]));
	}

	/**
	 * Delete a user's image
	 *
	 * @param string $id Primary key of the desired asset
	 */
	public function admin_delete($id = null)
	{
		if (empty($id) || !$this->Asset->isOwner($this->Auth->user('id'), $id)) {
			$this->Flash->error('Image could not be found.');
			$this->redirect($this->referer('index'));
		}

		if ($this->Asset->delete($id)) {
			$this->Flash->success('The image has been deleted.');
			$this->redirect(['action' => 'index']);
		}
		$this->Flash->error('Image could not be deleted.');
		$this->redirect($this->referer('index'));
	}
}
