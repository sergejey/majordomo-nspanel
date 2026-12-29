<?php

$dictionary = array(
	'NSPANEL_MQTT_HOST' => 'MQTT host',
	'NSPANEL_MQTT_PORT' => 'MQTT port',
	'NSPANEL_MQTT_BASE_TOPIC' => 'MQTT base topic',
	'NSPANEL_MULTIPLE_TOPICS_HELP' => 'Use "," for multiple topics',
	'NSPANEL_AUTH_REQUIRED' => 'Authorization required',
	'NSPANEL_MQTT_PATH' => 'MQTT path',
	'NSPANEL_SET_DEMO_CONFIG' => 'Set Demo config',
	'NSPANEL_LOG_RUNNING' => 'running %s',
	'NSPANEL_LOG_TOPICS' => 'Topics to watch: %s (Total: %d)',
	'NSPANEL_LOG_PATH' => 'Path: %s',
	'NSPANEL_LOG_SUBSCRIBING' => 'Subscribing to: %s',
	'NSPANEL_LOG_RECEIVED' => 'Received from %s (%s, %s): %s',
	'NSPANEL_LOG_PROCESSING' => "Processing (%s) %s:\n%s",
	'NSPANEL_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
