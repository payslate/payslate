<?php

declare(strict_types=1);

namespace PaySlate\Service;

use PaySlate\ServiceInterface;

final class InvoiceManager implements ServiceInterface {

	public function register(): void {
		add_action('init', [$this, 'register_post_type']);
	}

	public function register_post_type(): void {
		register_post_type('ps_invoice', [
			'labels'       => [
				'name'               => __('Invoices', 'payslate'),
				'singular_name'      => __('Invoice', 'payslate'),
				'add_new_item'       => __('Create Invoice', 'payslate'),
				'edit_item'          => __('Edit Invoice', 'payslate'),
				'search_items'       => __('Search Invoices', 'payslate'),
				'not_found'          => __('No invoices found.', 'payslate'),
				'not_found_in_trash' => __('No invoices in trash.', 'payslate'),
			],
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-money-alt',
			'supports'     => ['title', 'custom-fields'],
			'capability_type' => 'post',
			'map_meta_cap' => true,
		]);
	}
}
