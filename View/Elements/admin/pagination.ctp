<?php

// accept page_limit options, or use default set
$page_limits = (isset($page_limits)) ? $page_limits : [16, 48, 96];
?>

<div class="paging">
	<ul class="pager">
		<li class=""><?= $this->Paginator->prev('<i class="glyphicon glyphicon-chevron-left"></i> previous', ['escape' => false], null, ['escape' => false, 'class' => 'prev disabled']); ?></li>
		<li class=""><?= $this->Paginator->numbers(['separator' => '', 'modulus' => 4]); ?></li>

		<?php if ($page_limits !== false) : ?>

		<li class="dropdown page-limit">
			<a href="#"  role="button" data-target="#" class="dropdown-toggle"  data-toggle="dropdown"><?= $this->request->params['paging'][$this->Paginator->defaultModel()]['limit']; ?> per page</a>
			<ul class="dropdown-menu">
			<?php
				foreach ($page_limits as $limit) {
					echo $this->Html->tag('li', $this->Paginator->link($limit, ['limit' => $limit, 'page' => 1]));
				}
			?>
			</ul>
		</li>

		<?php endif; // show page limit links ?>

		<li class=""><?= $this->Paginator->next('next <i class="glyphicon glyphicon-chevron-right"></i>', ['escape' => false, 'class' => ''], null, ['escape' => false, 'class' => 'next disabled']); ?></li>
	</ul>
</div>

<?php if (isset($show_summary) && $show_summary) :
	?>
	<div class="paging-summary">
		<p class="small"><?= $this->Paginator->counter(['format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total.')]); ?></p>
	</div>
<?php endif; // summary
