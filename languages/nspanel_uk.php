<?php

$dictionary = array(
	'NSPANEL_MQTT_HOST' => 'Хост MQTT',
	'NSPANEL_MQTT_PORT' => 'Порт MQTT',
	'NSPANEL_MQTT_BASE_TOPIC' => 'Базовий топік MQTT',
	'NSPANEL_MULTIPLE_TOPICS_HELP' => 'Кілька топіків розділяйте комою',
	'NSPANEL_AUTH_REQUIRED' => 'Потрібна авторизація',
	'NSPANEL_MQTT_PATH' => 'Шлях MQTT',
	'NSPANEL_SET_DEMO_CONFIG' => 'Завантажити демо-конфігурацію',
	'NSPANEL_LOG_RUNNING' => 'запущено %s',
	'NSPANEL_LOG_TOPICS' => 'Відстежувані топіки: %s (всього: %d)',
	'NSPANEL_LOG_PATH' => 'Шлях: %s',
	'NSPANEL_LOG_SUBSCRIBING' => 'Підписка на: %s',
	'NSPANEL_LOG_RECEIVED' => 'Отримано від %s (%s, %s): %s',
	'NSPANEL_LOG_PROCESSING' => "Обробка (%s) %s:\n%s",
	'NSPANEL_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
