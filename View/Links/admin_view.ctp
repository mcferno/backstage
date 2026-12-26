<?php
	$this->set('contentSpan', 10);
?>
<div class="row">
	<div class="col-md-2 text-right action-bar">
		<div class="row">
			<div class="col-xs-6 col-md-12">
				<ul class="list-unstyled actions">
					<li><?= $this->Html->link('<span class="glyphicon glyphicon-pencil"></span> Edit this Link', ['controller' => 'links', 'action' => 'edit', $link['Link']['id']], ['class' => 'btn btn-default btn-block', 'escape' => false]); ?></li>
					<li><?= $this->Html->link('<span class="glyphicon glyphicon-picture"></span> Screenshot', ['controller' => 'links', 'action' => 'image', $link['Link']['id']], ['class' => 'btn btn-default btn-block', 'escape' => false]); ?></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="col-md-10">
		<div class="link-exchange link-view">
			<?= $this->element('../Links/_link_item', ['link' => $link]); ?>
		</div>

		<h3 class="text-right"><?= $this->Html->image('ui/icons/balloon.png'); ?> Comments</h3>
		<?= $this->element('common/chat-module', ['model' => 'Link', 'foreign_key' => $link['Link']['id']]); ?>
	</div>
</div>

<?php $this->element('common/tag-tally', ['action' => (Access::isOwner($link['Link']['user_id'])) ? 'my_links' : 'index']); ?>