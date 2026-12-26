<?php
echo $rss->header();

if (!isset($channel)) {
	$channel = [];
}
if (!isset($channel['title'])) {
	$channel['title'] = $title_for_layout;
}

echo $rss->document(
	$rss->channel(
		[], $channel, $content_for_layout
	)
);
