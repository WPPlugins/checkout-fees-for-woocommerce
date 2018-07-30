<?php
/**
 * Checkout Fees for WooCommerce - General Section Settings
 *
 * @version 2.4.0
 * @since   1.0.0
 * @author  Algoritmika Ltd.
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! class_exists( 'Alg_WC_Checkout_Fees_Settings_General' ) ) :

class Alg_WC_Checkout_Fees_Settings_General {

	/**
	 * Constructor.
	 *
	 * @version 2.2.2
	 */
	function __construct() {

		$this->id   = 'general';
		$this->desc = __( 'General', 'alg-woocommerce-fees' );

		add_filter( 'woocommerce_get_sections_alg_checkout_fees',              array( $this, 'settings_section' ) );
		add_filter( 'woocommerce_get_settings_alg_checkout_fees_' . $this->id, array( $this, 'get_settings' ), PHP_INT_MAX );

		add_action( 'woocommerce_admin_field_' . 'alg_woocommerce_checkout_fees_custom_link', array( $this, 'output_custom_link' ) );
	}

	/**
	 * output_custom_link.
	 *
	 * @version 2.2.2
	 * @since   2.2.2
	 */
	function output_custom_link( $value ) {
		$tooltip_html = ( isset( $value['desc_tip'] ) && '' != $value['desc_tip'] ) ?
			'<span class="woocommerce-help-tip" data-tip="' . $value['desc_tip'] . '"></span>' : '';
		?><tr valign="top">
			<th scope="row" class="titledesc">
				<label for="<?php echo esc_attr( $value['id'] ); ?>"><?php echo esc_html( $value['title'] ); ?></label><?php echo $tooltip_html; ?>
			</th>
			<td class="forminp forminp-<?php echo sanitize_title( $value['type'] ) ?>">
				<?php echo $value['link']; ?>
			</td>
		</tr><?php
	}

	/**
	 * settings_section.
	 */
	function settings_section( $sections ) {
		$sections[ $this->id ] = $this->desc;
		return $sections;
	}

	/**
	 * get_settings.
	 *
	 * @version 2.4.0
	 * @todo    [now] change capitalization
	 * @todo    [now] add "reset sections settings"
	 * @todo    [dev] maybe split into more separate sections (like "Info"), e.g.: "Per Product", "Advanced" etc.
	 */
	function get_settings() {
		$available_gateways = array();
		if ( function_exists( 'WC' ) && isset( $_GET['page'] ) && 'wc-settings' == $_GET['page'] && isset( $_GET['tab'] ) && 'alg_checkout_fees' == $_GET['tab'] ) {
			foreach ( WC()->payment_gateways->payment_gateways() as $key => $gateway ) {
				$available_gateways[ $key ] = $gateway->title;
			}
		}
		$settings = array(
			array(
				'title'     => __( 'Payment Gateway Based Fees and Discounts', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'id'        => 'alg_woocommerce_checkout_fees_options',
			),
			array(
				'title'     => __( 'Payment Gateway Based Fees and Discounts', 'alg-woocommerce-fees' ),
				'desc'      => '<strong>' . __( 'Enable', 'alg-woocommerce-fees' ) . '</strong>',
				'desc_tip'  => __( 'Enable extra fees or discounts for WooCommerce payment gateways.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_enabled',
				'default'   => 'yes',
				'type'      => 'checkbox',
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_options',
			),
			array(
				'title'     => __( 'Fees/Discounts per Product', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'id'        => 'alg_woocommerce_checkout_fees_per_product_options',
			),
			array(
				'title'     => __( 'Payment Gateways Fees and Discounts on per Product Basis', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Enable', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'This will add meta boxes with fees settings to each product\'s edit page.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_per_product_enabled',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'title'     => __( 'Add Product Title to Fee/Discount Title', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Add', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'This can help when you adding fees/discounts for variable products.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_per_product_add_product_name',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_per_product_options',
			),
			array(
				'title'     => __( 'General Options', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'id'        => 'alg_woocommerce_checkout_fees_general_options',
			),
			array(
				'title'     => __( 'Merge All Fees', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'This will merge all fees for a gateway into single line (i.e. will display it as a single fee on front end).', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Enable', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_merge_all_fees',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_general_options',
			),
			array(
				'title'     => __( 'Max Range Options', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'id'        => 'alg_woocommerce_checkout_fees_range_options',
			),
			array(
				'title'     => __( 'Max Total Discount', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'Negative number.', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Set 0 to disable.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_range_max_total_discounts',
				'default'   => 0,
				'type'      => 'number',
				'custom_attributes' => array( 'max' => 0 ),
			),
			array(
				'title'     => __( 'Max Total Fee', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Set 0 to disable.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_range_max_total_fees',
				'default'   => 0,
				'type'      => 'number',
				'custom_attributes' => array( 'min' => 0 ),
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_range_options',
			),
			array(
				'title'     => __( 'Global Extra Fee', 'alg-woocommerce-fees' ),
				'desc'      => __( 'This fee will be added to all gateways. Fee is fixed and not taxable.', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'id'        => 'alg_woocommerce_checkout_fees_global_fee_options',
			),
			array(
				'title'     => __( 'Global Extra Fee', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Enable', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_global_fee_enabled',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'title'     => __( 'Add as Extra Fee Only', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'Check this, if you want fee to be added only if there are already any other fees added for the gateway.', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Enable', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_global_fee_as_extra_enabled',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'title'     => __( 'Exclude from Gateways', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'Leave blank to include in all gateways.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_global_fee_gateways_excl',
				'default'   => '',
				'type'      => 'multiselect',
				'class'     => 'chosen_select',
				'options'   => $available_gateways,
			),
			array(
				'title'     => __( 'Fee Title', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Fee (or discount) title to show to customer.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_global_fee_title',
				'default'   => '',
				'type'      => 'text',
			),
			array(
				'title'     => __( 'Fee Value', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Fee (or discount) value.', 'alg-woocommerce-fees' ),
				'desc_tip'  => __( 'The value. For discount enter a negative number.', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_global_fee_value',
				'default'   => 0,
				'type'      => 'number',
				'custom_attributes' => array( 'step' => '0.0001' ),
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_global_fee_options',
			),
			array(
				'title'     => __( 'Cart Options', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'id'        => 'alg_woocommerce_checkout_fees_cart_options',
			),
			array(
				'title'     => __( 'Hide Gateways Fees and Discounts on Cart Page', 'alg-woocommerce-fees' ),
				'desc'      => __( 'Hide', 'alg-woocommerce-fees' ),
				'id'        => 'alg_woocommerce_checkout_fees_hide_on_cart',
				'default'   => 'no',
				'type'      => 'checkbox',
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_cart_options',
			),
			array(
				'title'     => __( 'Advanced Options', 'alg-woocommerce-fees' ),
				'type'      => 'title',
				'id'        => 'alg_woocommerce_checkout_fees_advanced_options',
			),
			array(
				'title'     => __( 'Delete All Plugin\'s Data', 'alg-woocommerce-fees' ),
				'link'      => '<a class="button-primary" href="' . add_query_arg( 'alg_woocommerce_checkout_fees_delete_all_data', '1' ) . '" ' .
					'onclick="return confirm(\'' . __( 'Are you sure?', 'alg-woocommerce-fees' ) . '\')"' . '>' . __( 'Delete', 'alg-woocommerce-fees' ) . '</a>',
				'id'        => 'alg_woocommerce_checkout_fees_delete_all_data',
				'type'      => 'alg_woocommerce_checkout_fees_custom_link',
			),
			array(
				'type'      => 'sectionend',
				'id'        => 'alg_woocommerce_checkout_fees_advanced_options',
			),
		);
		return $settings;
	}

}

endif;

return new Alg_WC_Checkout_Fees_Settings_General();
