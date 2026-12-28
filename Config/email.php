<?php

// allow the bootstrap.env.php to override this
if (!class_exists('EmailConfig')) {

	class EmailConfig
	{
		// left empty on purpose: without a 'from' address, features which send
		// email are disabled. See the README for the available settings.
		public $default = [];
	}

}
