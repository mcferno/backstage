<?php
	$this->set('suppressSubnav', true);
?>
<div class="col-sm-8 col-sm-offset-2 login">
	<h1>Login</h1>
	<?= $this->Flash->render(); ?>
	<?= $this->Flash->render('auth'); ?>
	<div class="users form">
	<?php echo $this->Form->create('User');?>
		<fieldset>
			<legend></legend>
		<?php
			echo $this->Form->input('username', ['autofocus' => 'autofocus', 'class' => 'form-control']);
			echo $this->Form->input('password', ['class' => 'form-control']);
		?>
		</fieldset>
	<?php echo $this->Form->end(['label' => 'Log In', 'class' => 'btn btn-primary pull-left']);?>
	<?php if ($can_reset_password) : ?>
	<?= $this->Html->link('Forgot my password', ['action' => 'forgot'], ['class' => 'pull-right']); ?>
	<?php endif; ?>
	</div>
</div>