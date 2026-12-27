<?php
	$screenshot = (isset($link['Link']['thumbnail'])) ? $link['Link']['thumbnail'] : false;
	$url_parts = parse_url($link['Link']['url']);
	// intentially avoid invalid URLs (ex: `javascript:`)
	$href = Link::isWebUrl($link['Link']['url']) ? h($link['Link']['url']) : '#';
	$target = (stripos($url_parts['host'] ?? '', $_SERVER['HTTP_HOST']) === false) ? '_blank' : '_top';
?>
<div class="link-item <?php if (!$screenshot) { echo 'no-screenshot'; } ?> clearfix">

<?php if ($screenshot) : ?>
<div class="screenshot">
	<a href="<?= $href; ?>" target="<?= $target; ?>" class="pull-left"><?= $this->Html->image($screenshot, ['cachebust' => true, 'class' => "media-object"]); ?></a>
</div>
<?php endif; // has screenshot ?>

<div class="media-body">

<div class="title">
	<a href="<?= $href; ?>" target="<?= $target; ?>" class="main"><?= h($link['Link']['title']); ?></a> <span class="muted long-link"><span class="extra">« </span><a href="<?= $href; ?>" target="<?= $target; ?>"><?= h($link['Link']['url']); ?></a><span class="extra"> »</span></span>
</div>

<div class="description">
<?php
	if (empty($link['Link']['description'])) {
		echo $this->Html->tag('span', 'no description', ['class' => 'muted']);
	} else {
		echo h($link['Link']['description']);
	}
?>
</div>

<div class="stats muted">
	&mdash; posted <?= date('M j', strtotime($link['Link']['created'])); ?> by
	<strong><?= $this->Html->link($link['User']['username'], (Access::isOwner($link['Link']['user_id'])) ? ['action' => 'my_links'] : ['action' => 'index', 'user' => $link['Link']['user_id']]); ?></strong>
	<small>
		(<?= $this->Time->timeAgoInWords($link['Link']['created'], ['end' => '+1 year', 'accuracy' => ['month' => 'month']]); ?>)
		<?php if ($link['Link']['sticky']) : ?><span class="glyphicon glyphicon-pushpin" title="Pinned"></span><?php endif; ?>
	</small>
</div>

<div class="interact">
	<?php
		if (!isset($hideComments)) {
			$count = isset($message_tally[$link['Link']['id']]) ? $message_tally[$link['Link']['id']] : 0;
			$badge = ($count === 0) ? 'custom badge-off' : 'success';
			echo $this->Html->link('<span class="badge badge-' . $badge . ' comments">'. $count .' comments</span>', ['action' => 'view', $link['Link']['id']], ['escape' => false, 'class' => 'view-link']);
		}
	?>
	<?php foreach ($link['Tag'] as $idx => $tag) : ?>
	<a href="<?= $this->Html->url(['controller' => 'links', 'action' => 'index', 'tag' => $tag['id']]); ?>"><span class="badge badge-<?= ($idx % 2 == 0) ? 'info' : 'pale'; ?>"><?= h($tag['name']); ?></span></a>
	<?php endforeach; ?>

	<?php if (!$this->request->is('mobile') && (Access::isOwner($link['Link']['user_id']) || Access::hasRole('Admin'))) : ?>
	<div class="controls" style="display:none;">
		<?= $this->Html->link($this->Html->image('ui/icons/image-pencil.png') . ' Thumbnail', ['action' => 'image', $link['Link']['id']], ['class' => 'btn btn-xs btn-inverse', 'title' => 'Change this link’s thumnail', 'escape' => false]); ?>
		<?= $this->Html->link($this->Html->image('ui/icons/pencil.png') . ' Edit', ['action' => 'edit', $link['Link']['id']], ['class' => 'btn btn-xs btn-inverse edit-btn', 'title' => 'Edit this link', 'escape' => false]); ?>
		<?= $this->Form->postLink($this->Html->image('ui/icons/prohibition.png') . ' Delete', ['action' => 'delete', $link['Link']['id']], ['class' => 'btn btn-xs btn-inverse', 'title' => 'Delete this link', 'escape' => false, 'confirm' => "Are you sure you want to delete the {$link['Link']['title']} link?"]); ?>
	</div>
	<?php endif; ?>
</div>

</div>

</div><!-- closing link item -->
