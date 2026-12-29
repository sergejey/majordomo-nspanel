<?php

$dictionary = array(
	'NSPANEL_MQTT_HOST' => 'Хост MQTT',
	'NSPANEL_MQTT_PORT' => 'Порт MQTT',
	'NSPANEL_MQTT_BASE_TOPIC' => 'Базовый топик MQTT',
	'NSPANEL_MULTIPLE_TOPICS_HELP' => 'Несколько топиков разделяйте запятой',
	'NSPANEL_AUTH_REQUIRED' => 'Требуется авторизация',
	'NSPANEL_MQTT_PATH' => 'Путь MQTT',
	'NSPANEL_SET_DEMO_CONFIG' => 'Загрузить демо-конфигурацию',
	'NSPANEL_LOG_RUNNING' => 'запущен %s',
	'NSPANEL_LOG_TOPICS' => 'Отслеживаемые топики: %s (всего: %d)',
	'NSPANEL_LOG_PATH' => 'Путь: %s',
	'NSPANEL_LOG_SUBSCRIBING' => 'Подписка на: %s',
	'NSPANEL_LOG_RECEIVED' => 'Получено от %s (%s, %s): %s',
	'NSPANEL_LOG_PROCESSING' => "Обработка (%s) %s:\n%s",
	'NSPANEL_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
