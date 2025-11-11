<?php
namespace WPO\IPS\Documents;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Filters for Proforma Invoice to work only with "Pravno lice" payment method
 */
class ProformaInvoiceFilters {

	public function __construct() {
		// Filter to check if document should be available for the order
		add_filter( 'wpo_wcpdf_document_is_allowed', array( $this, 'restrict_to_pravno_lice' ), 10, 2 );
	}

	/**
	 * Restrict Proforma Invoice to only "Pravno lice" payment method
	 *
	 * @param bool   $allowed  Whether the document is allowed
	 * @param object $document The document object
	 * @return bool
	 */
	public function restrict_to_pravno_lice( $allowed, $document ) {
		// Only apply this filter to Proforma Invoice
		if ( ! $document instanceof \WPO\IPS\Documents\ProformaInvoice ) {
			return $allowed;
		}

		// Check if order exists
		if ( empty( $document->order ) ) {
			return false;
		}

		// Get payment method
		$payment_method = $document->order->get_payment_method();

		// Only allow if payment method is "wc_pravno"
		if ( $payment_method !== 'wc_pravno' ) {
			return false;
		}

		return $allowed;
	}

}

// Initialize the filters
new ProformaInvoiceFilters();
