<?php

// Додати сторінку налаштування інтеграції в сторінці форми для того щоб зберегти токен бота та айді чату, а також чи потрібно відправляти дані в телеграм
// також додати загальну сторінку налаштувань інтеграцій де можна буде вибирати форми які будуть відправлятись туди, якщо вона не налаштована окремо для кожної форми

class REIntegration_Telegram
{
	public static function send($data)
	{
		$webhook_url = self::getWebhookUrl();
		$chat_id = self::getChatId();

		$message = self::formatMessage($data);

		$response = wp_remote_post($webhook_url, [
			'body' => [
				'chat_id' => $chat_id,
				'text' => $message,
				'parse_mode' => 'HTML',
			],
		]);
		if (is_wp_error($response)) {
			return false;
		}
		return true;
	}
	private static function getWebhookUrl()
	{
		return 'https://api.telegram.org/bot' . self::getToken() . '/sendMessage';
	}
	private static function getToken()
	{
		return REIntegration_Telegram_Settings::getOptions('telegram')['telegram_token'] ?? '';
	}
	private static function getChatId()
	{
		return REIntegration_Telegram_Settings::getOptions('telegram')['telegram_chat_id'] ?? '';
	}
	private static function formatMessage($data)
	{
		$message = "Нова форма:\n";
		foreach ($data as $key => $value) {
			$message .= "<b>" . esc_html($key) . ":</b> " . esc_html($value) . "\n";
		}
		return $message;
	}
}


class REIntegration_Telegram_Settings extends Settings
{
	public static function getPage()
	{
		ob_start();
		?>
		<div class="wrap">
			<h1>Налаштування Telegram</h1>
			<form method="post" action="">
				<?php self::printField([
					"name" => 'telegram_token',
					"label" => 'Токен бота',
					"slug" => 'telegram',
				]); ?>
				<?php self::printField([
					"name" => 'telegram_chat_id',
					"label" => 'ID чату',
					"slug" => 'telegram',
				]); ?>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
		$content = ob_get_clean();
		echo $content;
	}

	public static function getIcon()
	{
		self::printIcon([
			'icon' => "telegram.webp",
			'slug' => 'telegram',
		]);
	}
}