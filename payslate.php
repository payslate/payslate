<?php
/**
 * Plugin Name: PaySlate
 * Plugin URI:  https://payslate.app
 * Description: Beautiful invoicing for WordPress. Create, send, and get paid — right from wp-admin.
 * Version:     0.1.0
 * Requires at least: 6.4
 * Requires PHP: 8.2
 * Author:      PaySlate
 * Author URI:  https://payslate.app
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: payslate
 * Domain Path: /languages
 */

declare(strict_types=1);

namespace PaySlate;

defined('ABSPATH') || exit;

final class Plugin {

	private const VERSION = '0.1.0';
	private const MINIMUM_PHP = '8.2';

	private static ?self $instance = null;

	/** @var array<string, ServiceInterface> */
	private array $services = [];

	public static function instance(): self {
		return self::$instance ??= new self();
	}

	private function __construct() {
		if (version_compare(PHP_VERSION, self::MINIMUM_PHP, '<')) {
			add_action('admin_notices', [$this, 'render_php_notice']);
			return;
		}

		$this->define_constants();
		$this->register_services();
		$this->boot();
	}

	private function define_constants(): void {
		define('PAYSLATE_VERSION', self::VERSION);
		define('PAYSLATE_FILE', __FILE__);
		define('PAYSLATE_DIR', plugin_dir_path(__FILE__));
		define('PAYSLATE_URL', plugin_dir_url(__FILE__));
	}

	private function register_services(): void {
		$this->services = [
			'invoice'  => new Service\InvoiceManager(),
			'payment'  => new Service\PaymentGateway(),
			'renderer' => new Service\TemplateRenderer(),
		];
	}

	private function boot(): void {
		add_action('init', [$this, 'load_textdomain']);

		foreach ($this->services as $service) {
			$service->register();
		}
	}

	public function load_textdomain(): void {
		load_plugin_textdomain('payslate', false, dirname(plugin_basename(__FILE__)) . '/languages');
	}

	public function render_php_notice(): void {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html(
				sprintf(
					/* translators: 1: required PHP version 2: current PHP version */
					__('PaySlate requires PHP %1$s or later. You are running %2$s.', 'payslate'),
					self::MINIMUM_PHP,
					PHP_VERSION,
				)
			)
		);
	}

	/**
	 * @template T of ServiceInterface
	 * @param class-string<T> $id
	 * @return T
	 */
	public function service(string $id): ServiceInterface {
		return $this->services[$id] ?? throw new \InvalidArgumentException(
			sprintf('Unknown service: %s', $id)
		);
	}

	public function version(): string {
		return self::VERSION;
	}

	private function __clone() {}
	public function __wakeup(): never {
		throw new \LogicException('Cannot unserialize singleton.');
	}
}

interface ServiceInterface {
	public function register(): void;
}

function payslate(): Plugin {
	return Plugin::instance();
}

add_action('plugins_loaded', __NAMESPACE__ . '\\payslate');
