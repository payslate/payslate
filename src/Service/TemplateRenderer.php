<?php

declare(strict_types=1);

namespace PaySlate\Service;

use PaySlate\ServiceInterface;

final class TemplateRenderer implements ServiceInterface {

	public function register(): void {
		add_filter('template_include', [$this, 'maybe_render_invoice']);
	}

	public function maybe_render_invoice(string $template): string {
		if (! is_singular('ps_invoice')) {
			return $template;
		}

		$custom = PAYSLATE_DIR . 'templates/invoice.php';

		return file_exists($custom) ? $custom : $template;
	}
}
