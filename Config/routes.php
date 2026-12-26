<?php

// unpublished front-end website
if (Configure::read('Site.showPublicPages') === true) :

	CakePlugin::routes('Front');

else : // bring auth section to the front of the site

	// catch references to the old sub sections
	Router::redirect('/backstage/*', '/');

endif; // end of showPublicPages

/**
 * TOS and Privacy Statements. Required URLs for 3rd-party API usage.
 */
Router::connect('/terms', ['controller' => 'pages', 'action' => 'display', 'terms']);
Router::connect('/privacy-policy', ['controller' => 'pages', 'action' => 'display', 'privacy_policy']);

/**
 * Backstage, the user authenticated realm
 * =============================================================================
 */

// route params yeilding a base URI for the authenticated app
Configure::write('Site.backendUrl', ['controller' => 'users', 'action' => 'login']);

// attached to all authenticated user routes.
$route_default = ['prefix' => 'admin', 'admin' => true];
$app_prefix = (Configure::read('Site.showPublicPages') === true) ? '/backstage' : '';

/**
 * Helper function to generate authenticated routes. Follows the function signature
 * of Router::connect().
 */
$appRoute = function ($uri, $route = [], $params = []) use ($app_prefix, $route_default) {
	Router::connect("{$app_prefix}{$uri}", array_merge($route_default, $route), $params);
};

/**
 * User dashboard & login
 */
$appRoute((empty($app_prefix) ? '/' : ''), Configure::read('Site.backendUrl'));
$appRoute("/dashboard", ['controller' => 'users', 'action' => 'dashboard']);
$appRoute("/dashboard/updates/*", ['controller' => 'users', 'action' => 'updates']);
$appRoute("/account", ['controller' => 'users', 'action' => 'account']);
$appRoute("/account/groups", ['controller' => 'users', 'action' => 'fb_groups']);
$appRoute("/users/heartbeat/*", ['controller' => 'users', 'action' => 'heartbeat']);
$appRoute("/setup", ['controller' => 'users', 'action' => 'setup']);

/**
 * Image assets and various image apps
 */
$appRoute("/my-images/*", ['controller' => 'assets', 'action' => 'index']);
$appRoute("/all-images/*", ['controller' => 'assets', 'action' => 'users']);
$appRoute("/user/*", ['controller' => 'assets', 'action' => 'user']);
$appRoute("/assets/:action/*", ['controller' => 'assets']);

$appRoute("/albums/set_cover/*", ['controller' => 'albums', 'action' => 'set_cover']);
$appRoute("/albums/save/*", ['controller' => 'albums', 'action' => 'save']);
$appRoute("/albums/delete/*", ['controller' => 'albums', 'action' => 'delete']);
$appRoute("/albums/*", ['controller' => 'assets', 'action' => 'albums']);

$appRoute("/caption-battles", ['controller' => 'contests', 'action' => 'index']);
$appRoute("/caption-battles/:action/*", ['controller' => 'contests']);
$appRoute("/caption-battles/*", ['controller' => 'contests', 'action' => 'index']);

$appRoute("/meme-generator/*", ['controller' => 'pages', 'action' => 'meme_generator']);

/**
 * CMS content pages
 */
Router::redirect("{$app_prefix}/page", "{$app_prefix}/dashboard");
$appRoute("/page/:uri", ['controller' => 'pages', 'action'=> 'content'], ['uri' => '.+']);

/**
 * Social bookmarking
 */
$appRoute("/link-exchange", ['controller' => 'links', 'action' => 'index']);
$appRoute("/link-exchange/my-links/*", ['controller' => 'links', 'action' => 'my_links']);
$appRoute("/link-exchange/:action/*", ['controller' => 'links']);
$appRoute("/link-exchange/*", ['controller' => 'links', 'action' => 'index']);

/**
 * Video catalogues
 */
$appRoute("/videos", ['controller' => 'videos', 'action' => 'index']);
$appRoute("/videos/my-videos/*", ['controller' => 'videos', 'action' => 'my_videos']);
$appRoute("/videos/:action/*", ['controller' => 'videos']);

/**
 * Misc apps and sections
 */
$appRoute("/chat", ['controller' => 'users', 'action' => 'group_chat']);
$appRoute("/messages/add/*", ['controller' => 'messages', 'action' => 'add']);
$appRoute("/tags/:action/*", ['controller' => 'tags']);
$appRoute("/users/reset/:token", ['controller' => 'users', 'action' => 'reset']);
$appRoute("/users/:action/*", ['controller' => 'users']);
$appRoute("/accounts/:action/*", ['controller' => 'accounts']);
$appRoute("/messages/:action/*", ['controller' => 'messages']);
$appRoute("/pages/:action/*", ['controller' => 'pages']);

// =============================================================================

unset($adminRoute, $route_default, $app_prefix);
