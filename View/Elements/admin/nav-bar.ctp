<?php

$userIsLoggedIn = $this->Session->check('Auth.User') === true;
$showIncompleteSections = Configure::read('Site.showIncompleteSections') === true;

$imageSectionIsActive = $this->request->controller == 'assets';
$appsSectionIsActive = ($this->request->controller == 'pages' && $this->request->action == 'admin_meme_generator')
	|| $this->request->controller == 'contests'
	|| (!$showIncompleteSections && $this->request->controller == 'links');
$otherSectionIsActive = in_array($this->request->controller, ['links', 'posts', 'videos']);

?>
<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
	<div class="navbar-header">
		<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</button>
		<?= $this->Html->link($siteName, ['controller' => 'users', 'action' => 'dashboard'], ['class' => 'navbar-brand']); ?>

		<?php if ($userIsLoggedIn) : ?>
		<div class="status navbar-left">
			<div><a class="navbar-link" href="<?= $this->Html->url(['controller' => 'users', 'action' => 'updates']); ?>" title="Unread Network Updates"><span class="glyphicon-flag glyphicon"></span><span class="badge badge-custom badge-<?= empty($state['new_updates']) ? 'off' : 'on'; ?> updates-count"><?= empty($state['new_updates']) ? 0 : $state['new_updates']; ?></span></a></div>
			<div><a class="navbar-link" href="<?= $this->Html->url(['controller' => 'users', 'action' => 'group_chat']); ?>" title="Unread Chat Messages"><span class="glyphicon-envelope glyphicon"></span><span class="badge badge-custom badge-<?= empty($state['new_messages']) ? 'off' : 'on'; ?> message-count"><?= empty($state['new_messages']) ? 0 : $state['new_messages']; ?></span></a></div>
			<div><span class="glyphicon-user glyphicon" title="Online Users"></span><span class="badge badge-info online-count" title="Online Users"><?= count($state['online']); ?></span></div>
		</div>
		<?php endif; // authenticated ?>
	</div>

	<div class="collapse navbar-collapse">
		<ul class="nav navbar-nav">

			<?php if ($userIsLoggedIn) : ?>

			<li <?= $imageSectionIsActive ? 'class="active dropdown"' : 'class="dropdown"'; ?>>
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">Images <b class="caret"></b></a>
				<ul class="dropdown-menu">
					<li><?= $this->Html->link('<span class="glyphicon-picture glyphicon"></span> <strong>My Images</strong>', ['controller' => 'assets', 'action' => 'index'], ['escape' => false]); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon-text-width glyphicon"></span> <span>Meme Templates</span>', ['controller' => 'assets', 'action' => 'users', 'type' => 'Meme-Templates'], ['escape' => false, 'title' => 'Images without any text']); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon-th glyphicon"></span> <span>All User Images</span>', ['controller' => 'assets', 'action' => 'admin_users'], ['escape' => false, 'title' => 'Images from all users']); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon-th-large glyphicon"></span> <span>All Memes</span>', ['controller' => 'assets', 'action' => 'users', 'type' => 'Meme'], ['escape' => false, 'title' => 'Images with text already applied']); ?></li>
					<?php if ($showIncompleteSections) : ?>
					<li><?= $this->Html->link('<span class="glyphicon-fire glyphicon"></span> <span>Caption Battles</span>', ['controller' => 'contests', 'action' => 'index'], ['escape' => false]); ?></li>
					<?php endif; ?>
					<li class="divider extra"></li>
					<li><?= $this->Html->link('<span class="glyphicon-camera glyphicon"></span> <strong>My Albums</strong>', ['controller' => 'assets', 'action' => 'albums', 'user' => $this->Session->read('Auth.User.id')], ['escape' => false]); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon-book glyphicon"></span> <span>All User Albums</span>', ['controller' => 'assets', 'action' => 'albums'], ['escape' => false]); ?></li>


					<li class="divider extra"></li>
					<li><?= $this->Html->link('<span class="glyphicon-upload glyphicon"></span> <strong>Upload Image</strong>', ['controller' => 'assets', 'action' => 'index'], ['escape' => false, 'class' => 'image-upload-btn']); ?></li>

				</ul>
			</li>

			<li><?= $this->Html->link('Meme Generator', ['controller' => 'pages', 'action' => 'meme_generator'], ['escape' => false]); ?></li>

			<?php if (!$showIncompleteSections) : ?>
			<li <?= $appsSectionIsActive ? 'class="active dropdown"' : 'class="dropdown"'; ?>>
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">Apps <b class="caret"></b></a>
				<ul class="dropdown-menu">
					<li><?= $this->Html->link('<span class="glyphicon-fire glyphicon"></span> <span>Caption Battles</span>', ['controller' => 'contests', 'action' => 'index'], ['escape' => false]); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon-star glyphicon"></span> <span>Links</span>', ['controller' => 'links', 'action' => 'index'], ['escape' => false]); ?></li>
				</ul>
			</li>

			<?php else : ?>
			<li class="dropdown <?= $otherSectionIsActive ? 'active' : ''; ?>">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown" title="View other site features">Other <b class="caret"></b></a>
				<ul class="dropdown-menu">
					<li><?= $this->Html->link('<span class="glyphicon-star glyphicon"></span> <span>Links</span>', ['controller' => 'links', 'action' => 'index'], ['escape' => false]); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon-facetime-video glyphicon"></span> <span>Videos</span>', ['controller' => 'videos', 'action' => 'index'], ['escape' => false]); ?></li>
				</ul>
			</li>
			<?php endif; ?>

			<li <?php if ($this->request->controller == 'users' && $this->request->action == 'admin_group_chat') { echo 'class="active"'; } ?>><?= $this->Html->link('Chat ', ['controller' => 'users', 'action' => 'group_chat'], ['escape' => false,'class' => 'chat-link', 'title' => 'Chat with online users']); ?></li>

			<li class="visible-xs"><a href="" class="image-upload-btn" title="Upload an image"><span class="glyphicon glyphicon-cloud-upload"></span> Upload Image</a></li>
			<li class="visible-sm visible-md visible-lg"><a href="" class="image-upload-btn" title="Upload an image"><span class="glyphicon glyphicon-cloud-upload"></span></a></li>

			<?php else : // non-authenticated ?>

			<li <?php if ($this->request->controller == 'users' && $this->request->action == 'admin_dashboard') { echo 'class="active"'; } ?>><?= $this->Html->link('<span class="glyphicon-home glyphicon"></span> Home', ['controller' => 'users', 'action' => 'dashboard'], ['escape' => false]); ?></li>

			<?php endif; ?>
		</ul>

		<?php if ($userIsLoggedIn) : ?>

		<ul class="nav navbar-nav navbar-right navbar-avatar">

			<li class="dropdown">
				<a href="#" class="dropdown-toggle username-dd" data-toggle="dropdown"><?= $this->Session->read('Auth.User.username');?></a>
				<ul class="dropdown-menu">
					<li><?= $this->Html->link('<span class="glyphicon-pencil glyphicon"></span> Edit Account', ['controller' => 'users', 'action' => 'account'], ['escape' => false]); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon-off glyphicon"></span> Logout', ['controller' => 'users', 'action' => 'logout'], ['escape' => false]); ?></li>

					<?php if (Access::hasRole('Admin')) : ?>

						<li class="divider"></li>
						<li><?= $this->Html->link('<span class="glyphicon-plus-sign glyphicon"></span> Add New User', ['controller' => 'users', 'action' => 'add'], ['escape' => false]); ?></li>
						<li><?= $this->Html->link('<span class="glyphicon-th-list glyphicon"></span> List Users', ['controller' => 'users', 'action' => 'index'], ['escape' => false]); ?></li>
						<li class="divider"></li>
						<li><?= $this->Html->link('<span class="glyphicon-comment glyphicon"></span> Message Log', ['controller' => 'messages', 'action' => 'index'], ['escape' => false]); ?></li>
						<li><?= $this->Html->link('<span class="glyphicon-tags glyphicon"></span> Tag List', ['controller' => 'tags', 'action' => 'index'], ['escape' => false]); ?></li>
						<li><?= $this->Html->link('<span class="glyphicon-flash glyphicon"></span> Social Scraper', ['controller' => 'accounts', 'action' => 'index'], ['escape' => false]); ?></li>
						<li class="divider"></li>
						<li><?= $this->Html->link('<span class="glyphicon-refresh glyphicon"></span> Clear Cache', ['controller' => 'pages', 'action' => 'clear_cache'], ['escape' => false]); ?></li>

					<?php endif; // admin-only ?>
				</ul>
			</li>
		</ul>

		<?php endif; // authenticated ?>
	</div><!--/.navbar-collapse -->

<?php if ($userIsLoggedIn) : ?>
<div class="slideout" style="display:none;">
	<span class="title">Online Users</span><span class="glyphicon glyphicon-user"></span><span class="names"></span>
</div>
<?php endif; // authenticated ?>
</nav>
