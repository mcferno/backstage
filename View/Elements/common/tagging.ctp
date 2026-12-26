<?php

$this->Html->script([
	'/lib/select2-3.2/select2.min.js',
	'tagging.js?t=' . filemtime(JS . 'tagging.js')
], ['inline' => false]);

$this->Html->css('/lib/select2-3.2/select2.css', null, ['inline' => false]);

$this->Form->unlockField('Tagging.tags');
echo $this->Form->input('Tagging.tags', ['type' => 'hidden', 'class' => 'content-tags full']);
echo $this->Form->input('Tagging.model', ['type' => 'hidden', 'value' => $model]);
echo $this->Form->input('Tagging.foreign_id', ['type' => 'hidden', 'value' => isset($foreign_key) ? $foreign_key : '']);
echo $this->Form->input('Tagging.user_id', ['type' => 'hidden', 'value' => $this->Session->read('Auth.User.id')]);
?>
<script type="text/javascript">
AppEnv['Config']['Tagging'] = <?= json_encode([
	'selectTags' => $tags,
	'taggingMode' => (isset($mode) ? $mode : false)
]); ?>
</script>