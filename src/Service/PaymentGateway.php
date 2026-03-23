<?php

declare(strict_types=1);

namespace PaySlate\Service;

use PaySlate\ServiceInterface;

final class PaymentGateway implements ServiceInterface {

	public function register(): void {
		add_action('rest_api_init', [$this, 'register_routes']);
	}

	public function register_routes(): void {
		register_rest_route('payslate/v1', '/invoices/(?P<id>\d+)/pay', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [$this, 'handle_payment'],
			'permission_callback' => '__return_true',
			'args'                => [
				'id' => [
					'required'          => true,
					'validate_callback' => static fn(mixed $v): bool => is_numeric($v) && (int) $v > 0,
					'sanitize_callback' => static fn(mixed $v): int => absint($v),
				],
			],
		]);
	}

	public function handle_payment(\WP_REST_Request $request): \WP_REST_Response {
		$invoice_id = $request->get_param('id');

		return new \WP_REST_Response([
			'status'  => 'pending',
			'invoice' => $invoice_id,
			'message' => __('Payment processing not yet implemented.', 'payslate'),
		], 200);
	}
}
