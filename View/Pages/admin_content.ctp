<?php

$this->set([
	'contentSpan' => $page['Page']['content_width'],
	'suppressSubnav' => true,
	'title' => htmlentities((string)$page['Page']['title'])
]);

echo $page['Page']['content'];

if (Access::hasRole('Admin')) : ?>

<hr>
<?= $this->Html->link('Edit this page', ['action' => 'edit', $page['Page']['id']], ['class' => 'btn btn-default']); ?>

<?php endif; ?>
