<?php
/**
 * Checkout Fees for WooCommerce - Info Section Settings
 *
 * @version 2.4.0
 * @since   2.4.0
 * @author  Algoritmika Ltd.
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! class_exists( 'Alg_WC_Checkout_Fees_Settings_Info' ) ) :

class Alg_WC_Checkout_Fees_Settings_Info {

	/**
	 * Constructor.
	 *
	 * @version 2.4.0
	 * @since   2.4.0
	 */
	function __construct() {

		$this->id   = 'info';
		$this->desc = __( 'Info', 'alg-woocommerce-fees' );

		add_filter( 'woocommerce_get_sections_alg_checkout_fees',              array( $this, 'settings_section' ) );
		add_filter( 'woocommerce_get_settings_alg_checkout_fees_' . $this->id, array( $this, 'get_settings' ), PHP_INT_MAX );
	}

	/**
	 * settings_section.
	 *
	 * @version 2.4.0
	 * @since   2.4.0
	 */
	function settings_section( $sections ) {
		$sections[ $this->id ] = $this->desc;
		return $sections;
	}

	/**
	 * get_settings.
	 *
	 * @version 2.4.0
	 * @since   2.4.0
	 * @todo    [now] unclean textarea
	 */
	function get_settings() {
		$settings = array(
			array(
				'title'     => __( 'Info on Single Product', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'desc'      =>
					sprintf( __( 'Values that will be replaced in templates below are: %s.', 'alg-woocommerce-fees' ),
						'<code>' . implode( '</code>, <code>', array(
							'%gateway_title%',
							'%gateway_description%',
							'%gateway_icon%',
							'%product_title%',
							'%product_gateway_price%',
							'%product_variation_atts%',
							'%product_original_price%',
							'%product_price_diff%',
							'%product_price_diff_percent%',
						) ) . '</code>' ) . '<br>' . '<br>' .
					sprintf( __( 'You can also use %s and %s shortcodes. Or %s and %s functions.', 'alg-woocommerce-fees' ),
						'<code>[alg_show_checkout_fees_full_info]</code>',
						'<code>[alg_show_checkout_fees_lowest_price_info]</code>',
						'<code>do_shortcode( \'[alg_show_checkout_fees_full_info]\' );</code>',
						'<code>do_shortcode( \'[alg_show_checkout_fees_lowest_price_info]\' );</code>'
					),
				'id'        => 'alg_woocommerce_checkout_fees_info_options',
			),
			array(
				'title'     => __( 'Info on Single Product Page', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Show', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'This will add gateway fee/discount info on single product frontend page.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_info_enabled',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'desc'      => __( 'Start HTML', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_info_start_template',
				'default'   => '<table>',
				'type'      => 'textarea',
				'css'       => 'width:100%',
			),
			array(
				'desc'      => __( 'Row Template HTML', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_info_row_template',
				'default'   => '<tr><td><strong>%gateway_title%</strong></td><td>%product_original_price%</td><td>%product_gateway_price%</td><td>%product_price_diff%</td></tr>',
				'type'      => 'textarea',
				'css'       => 'width:100%',
			),
			array(
				'desc'      => __( 'End HTML', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_info_end_template',
				'default'   => '</table>',
				'type'      => 'textarea',
				'css'       => 'width:100%',
			),
			array(
				'desc'      => __( 'Position', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_info_hook',
				'default'   => 'woocommerce_single_product_summary',
				'type'      => 'select',
				'options'   => array(
					'woocommerce_single_product_summary'        => __( 'Inside product summary', 'alg-woocommerce-fees' ),
					'woocommerce_before_single_product_summary' => __( 'Before product summary', 'alg-woocommerce-fees' ),
					'woocommerce_after_single_product_summary'  => __( 'After product summary',  'alg-woocommerce-fees' ),
				),
			),
			array(
				'desc'      => __( 'Position Order', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_info_hook_priority',
				'default'   => 20,
				'type'      => 'number',
			),
			array(
				'title'     => __( 'Lowest Price Info on Single Product Page', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Show', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'This will add gateway fee/discount lowest price info on single product frontend page.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_lowest_price_info_enabled',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'desc'      => __( 'Template HTML', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_lowest_price_info_template',
				'default'   => '<p><strong>%gateway_title%</strong> %product_gateway_price% (%product_price_diff%)</p>',
				'type'      => 'textarea',
				'css'       => 'width:100%',
			),
			array(
				'desc'      => __( 'Position', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_lowest_price_info_hook',
				'default'   => 'woocommerce_single_product_summary',
				'type'      => 'select',
				'options'   => array(
					'woocommerce_single_product_summary'        => __( 'Inside product summary', 'alg-woocommerce-fees' ),
					'woocommerce_before_single_product_summary' => __( 'Before product summary', 'alg-woocommerce-fees' ),
					'woocommerce_after_single_product_summary'  => __( 'After product summary',  'alg-woocommerce-fees' ),
				),
			),
			array(
				'desc'      => __( 'Position Order', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_lowest_price_info_hook_priority',
				'default'   => 20,
				'type'      => 'number',
			),
			array(
				'title'     => __( 'Variable Products Info', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_variable_info',
				'default'   => 'for_each_variation',
				'type'      => 'select',
				'options'   => array(
					'for_each_variation' => __( 'For each variation', 'alg-woocommerce-fees' ),
					'ranges'             => __( 'As price range', 'alg-woocommerce-fees' ),
				),
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_info_options',
			),
		);
		return $settings;
	}

}

endif;

return new Alg_WC_Checkout_Fees_Settings_Info();
