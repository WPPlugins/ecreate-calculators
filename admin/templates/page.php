<?php
/**
 * The settings page: the preview stays on the left, the settings sit in tabs
 * on the right.
 *
 * @package Ecreate_Calculators
 *
 * @var array $settings    Saved settings.
 * @var array $presets     Design presets.
 * @var array $calculators Available calculators.
 * @var bool  $saved       Whether settings were just saved.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eccalc_first    = key( $calculators );
$eccalc_defaults = Eccalc_Settings::get_defaults();

$eccalc_tabs = array(
	'style'    => __( 'Style', 'ecreate-calculators' ),
	'currency' => __( 'Currency and numbers', 'ecreate-calculators' ),
	'parts'    => __( 'Parts to show', 'ecreate-calculators' ),
	'wording'  => __( 'Wording and button', 'ecreate-calculators' ),
	'howto'    => __( 'How to use', 'ecreate-calculators' ),
);
?>
<div class="wrap eccalc-wrap">

	<h1><?php esc_html_e( 'Calculators', 'ecreate-calculators' ); ?></h1>
	<p class="eccalc-intro">
		<?php esc_html_e( 'These are the defaults for every calculator on your site. Any single calculator can override them in the block, the widget or the shortcode.', 'ecreate-calculators' ); ?>
	</p>

	<?php if ( $saved ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'ecreate-calculators' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="eccalc-settings-form">
		<input type="hidden" name="action" value="eccalc_save_settings"/>
		<?php wp_nonce_field( 'eccalc_save_settings' ); ?>

		<div class="eccalc-split">

			<div class="eccalc-side">
				<div class="eccalc-sticky">

					<div class="eccalc-card eccalc-preview-card">
						<div class="eccalc-card-head">
							<h2><?php esc_html_e( 'Live preview', 'ecreate-calculators' ); ?></h2>
							<p class="eccalc-preview-tools">
								<label for="eccalc-preview-type"><?php esc_html_e( 'Showing', 'ecreate-calculators' ); ?></label>
								<select id="eccalc-preview-type" name="eccalc[preview_type]">
									<?php foreach ( $calculators as $eccalc_id => $eccalc_calculator ) : ?>
										<option value="<?php echo esc_attr( $eccalc_id ); ?>"><?php echo esc_html( $eccalc_calculator['label'] ); ?></option>
									<?php endforeach; ?>
								</select>
							</p>
						</div>
						<div id="eccalc-preview" class="eccalc-preview">
							<?php
							// The renderer escapes everything it prints.
							echo Eccalc_Render::render( $eccalc_first ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
						<p class="eccalc-help"><?php esc_html_e( 'The preview follows your changes and stays on screen while you work. Nothing is saved until you press Save settings.', 'ecreate-calculators' ); ?></p>
					</div>

					<div class="eccalc-promo">
						<span class="dashicons dashicons-admin-tools eccalc-promo-icon"></span>
						<div class="eccalc-promo-text">
							<h3><?php esc_html_e( 'Need a calculator we do not have?', 'ecreate-calculators' ); ?></h3>
							<p><?php esc_html_e( 'We build custom calculators, quote forms and pricing tools that match your brand and connect to your website.', 'ecreate-calculators' ); ?></p>
						</div>
						<a class="button eccalc-promo-button" href="https://www.ecreateinfotech.com/contact/?utm_source=wp-plugin&amp;utm_medium=settings&amp;utm_campaign=ecreate-calculators" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Contact Us', 'ecreate-calculators' ); ?></a>
					</div>
				</div>
			</div>

			<div class="eccalc-main">

				<h2 class="nav-tab-wrapper eccalc-tabs" role="tablist">
					<?php $eccalc_index = 0; ?>
					<?php foreach ( $eccalc_tabs as $eccalc_tab_id => $eccalc_tab_label ) : ?>
						<a class="nav-tab<?php echo 0 === $eccalc_index ? ' nav-tab-active' : ''; ?>"
							href="#eccalc-tab-<?php echo esc_attr( $eccalc_tab_id ); ?>"
							id="eccalc-tab-link-<?php echo esc_attr( $eccalc_tab_id ); ?>"
							role="tab" aria-controls="eccalc-tab-<?php echo esc_attr( $eccalc_tab_id ); ?>"
							aria-selected="<?php echo 0 === $eccalc_index ? 'true' : 'false'; ?>"
							data-tab="<?php echo esc_attr( $eccalc_tab_id ); ?>"><?php echo esc_html( $eccalc_tab_label ); ?></a>
						<?php $eccalc_index++; ?>
					<?php endforeach; ?>
				</h2>

				<div class="eccalc-card eccalc-panel" id="eccalc-tab-style" role="tabpanel" aria-labelledby="eccalc-tab-link-style">
					<p class="eccalc-help"><?php esc_html_e( 'Pick a starting point, then change any colour below.', 'ecreate-calculators' ); ?></p>

					<div class="eccalc-presets">
						<?php foreach ( $presets as $eccalc_preset_id => $eccalc_preset ) : ?>
							<label class="eccalc-preset">
								<input type="radio" name="eccalc[preset]" value="<?php echo esc_attr( $eccalc_preset_id ); ?>"
									<?php checked( $settings['preset'], $eccalc_preset_id ); ?> data-preset="<?php echo esc_attr( $eccalc_preset_id ); ?>"/>
								<span class="eccalc-preset-swatch" style="background:<?php echo esc_attr( $eccalc_preset['values']['background'] ); ?>;border-color:<?php echo esc_attr( $eccalc_preset['values']['border'] ); ?>">
									<span style="background:<?php echo esc_attr( $eccalc_preset['values']['accent'] ); ?>"></span>
									<span style="background:<?php echo esc_attr( $eccalc_preset['values']['result_bg'] ); ?>"></span>
									<span style="background:<?php echo esc_attr( $eccalc_preset['values']['text'] ); ?>"></span>
								</span>
								<span class="eccalc-preset-name"><?php echo esc_html( $eccalc_preset['label'] ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="eccalc-layout"><?php esc_html_e( 'Layout', 'ecreate-calculators' ); ?></label></th>
							<td>
								<select name="eccalc[layout]" id="eccalc-layout">
									<option value="split" <?php selected( $settings['layout'], 'split' ); ?>><?php esc_html_e( 'Side by side', 'ecreate-calculators' ); ?></option>
									<option value="card" <?php selected( $settings['layout'], 'card' ); ?>><?php esc_html_e( 'Card', 'ecreate-calculators' ); ?></option>
									<option value="stacked" <?php selected( $settings['layout'], 'stacked' ); ?>><?php esc_html_e( 'Stacked', 'ecreate-calculators' ); ?></option>
									<option value="minimal" <?php selected( $settings['layout'], 'minimal' ); ?>><?php esc_html_e( 'Minimal', 'ecreate-calculators' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Colours', 'ecreate-calculators' ); ?></th>
							<td class="eccalc-colors">
								<?php
								$eccalc_colors = array(
									'accent'     => __( 'Accent', 'ecreate-calculators' ),
									'background' => __( 'Background', 'ecreate-calculators' ),
									'text'       => __( 'Text', 'ecreate-calculators' ),
									'muted'      => __( 'Secondary text', 'ecreate-calculators' ),
									'border'     => __( 'Borders', 'ecreate-calculators' ),
									'result_bg'  => __( 'Result panel', 'ecreate-calculators' ),
								);
								?>
								<?php foreach ( $eccalc_colors as $eccalc_color_key => $eccalc_color_label ) : ?>
									<div class="eccalc-color">
										<label for="eccalc-color-<?php echo esc_attr( $eccalc_color_key ); ?>"><?php echo esc_html( $eccalc_color_label ); ?></label>
										<input type="text" class="eccalc-color-field" id="eccalc-color-<?php echo esc_attr( $eccalc_color_key ); ?>"
											name="eccalc[<?php echo esc_attr( $eccalc_color_key ); ?>]"
											value="<?php echo esc_attr( $settings[ $eccalc_color_key ] ); ?>"
											data-color="<?php echo esc_attr( $eccalc_color_key ); ?>"
											data-default-color="<?php echo esc_attr( $eccalc_defaults[ $eccalc_color_key ] ); ?>"/>
									</div>
								<?php endforeach; ?>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="eccalc-radius"><?php esc_html_e( 'Corner radius', 'ecreate-calculators' ); ?></label></th>
							<td>
								<input type="number" class="small-text" id="eccalc-radius" name="eccalc[radius]" min="0" max="40" value="<?php echo esc_attr( $settings['radius'] ); ?>"/> px
								<input type="hidden" name="eccalc[shadow]" value="none"/>
								<label class="eccalc-inline">
									<input type="checkbox" name="eccalc[shadow]" value="soft" <?php checked( $settings['shadow'], 'soft' ); ?>/>
									<?php esc_html_e( 'Soft shadow', 'ecreate-calculators' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Sizes', 'ecreate-calculators' ); ?></th>
							<td class="eccalc-sizes">
								<label><?php esc_html_e( 'Text', 'ecreate-calculators' ); ?>
									<input type="number" class="small-text" name="eccalc[font_size]" min="10" max="30" value="<?php echo esc_attr( $settings['font_size'] ); ?>"/></label>
								<label><?php esc_html_e( 'Result', 'ecreate-calculators' ); ?>
									<input type="number" class="small-text" name="eccalc[result_size]" min="14" max="80" value="<?php echo esc_attr( $settings['result_size'] ); ?>"/></label>
								<label><?php esc_html_e( 'Spacing', 'ecreate-calculators' ); ?>
									<input type="number" class="small-text" name="eccalc[spacing]" min="4" max="60" value="<?php echo esc_attr( $settings['spacing'] ); ?>"/></label>
								<label><?php esc_html_e( 'Maximum width', 'ecreate-calculators' ); ?>
									<input type="number" class="small-text" name="eccalc[max_width]" min="0" max="2000" step="10" value="<?php echo esc_attr( $settings['max_width'] ); ?>"/></label>
								<p class="eccalc-help"><?php esc_html_e( 'Sizes are in pixels. Maximum width 0 means it fills the space it sits in.', 'ecreate-calculators' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="eccalc-card eccalc-panel" id="eccalc-tab-currency" role="tabpanel" aria-labelledby="eccalc-tab-link-currency">
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="eccalc-currency"><?php esc_html_e( 'Currency symbol', 'ecreate-calculators' ); ?></label></th>
							<td>
								<input type="text" class="small-text" id="eccalc-currency" name="eccalc[currency_symbol]" maxlength="8" value="<?php echo esc_attr( $settings['currency_symbol'] ); ?>"/>
								<select name="eccalc[currency_place]">
									<option value="before" <?php selected( $settings['currency_place'], 'before' ); ?>><?php esc_html_e( 'Before the number', 'ecreate-calculators' ); ?></option>
									<option value="after" <?php selected( $settings['currency_place'], 'after' ); ?>><?php esc_html_e( 'After the number', 'ecreate-calculators' ); ?></option>
								</select>
								<p class="eccalc-help"><?php esc_html_e( 'Any symbol or code works, for example $, EUR, R$ or Rp.', 'ecreate-calculators' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Visitor choice', 'ecreate-calculators' ); ?></th>
							<td>
								<input type="hidden" name="eccalc[currency_picker]" value="no"/>
								<label>
									<input type="checkbox" name="eccalc[currency_picker]" value="yes" <?php checked( $settings['currency_picker'], 'yes' ); ?>/>
									<?php esc_html_e( 'Let visitors pick their own currency', 'ecreate-calculators' ); ?>
								</label>
								<p>
									<label for="eccalc-currency-code"><?php esc_html_e( 'Start with', 'ecreate-calculators' ); ?></label>
									<select name="eccalc[currency_code]" id="eccalc-currency-code">
										<?php foreach ( Eccalc_Currencies::all() as $eccalc_code => $eccalc_currency ) : ?>
											<option value="<?php echo esc_attr( $eccalc_code ); ?>" <?php selected( $settings['currency_code'], $eccalc_code ); ?>><?php echo esc_html( Eccalc_Currencies::label( $eccalc_code ) ); ?></option>
										<?php endforeach; ?>
									</select>
								</p>
								<p class="eccalc-help"><?php esc_html_e( 'A dropdown appears above the fields. Choosing a currency changes the symbol, its position and the number format. The symbol above is used when this is off.', 'ecreate-calculators' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="eccalc-number-format"><?php esc_html_e( 'Number format', 'ecreate-calculators' ); ?></label></th>
							<td>
								<select name="eccalc[number_format]" id="eccalc-number-format">
									<option value="international" <?php selected( $settings['number_format'], 'international' ); ?>>1,234,567.89</option>
									<option value="indian" <?php selected( $settings['number_format'], 'indian' ); ?>>12,34,567.89</option>
									<option value="european" <?php selected( $settings['number_format'], 'european' ); ?>>1.234.567,89</option>
									<option value="space" <?php selected( $settings['number_format'], 'space' ); ?>>1 234 567,89</option>
								</select>
								<label class="eccalc-inline"><?php esc_html_e( 'Decimal places', 'ecreate-calculators' ); ?>
									<input type="number" class="small-text" name="eccalc[decimals]" min="0" max="4" value="<?php echo esc_attr( $settings['decimals'] ); ?>"/></label>
							</td>
						</tr>
						<?php if ( Eccalc_Calculators::any_uses_units() ) : ?>
						<tr>
							<th scope="row"><label for="eccalc-units"><?php esc_html_e( 'Units', 'ecreate-calculators' ); ?></label></th>
							<td>
								<select name="eccalc[units]" id="eccalc-units">
									<option value="metric" <?php selected( $settings['units'], 'metric' ); ?>><?php esc_html_e( 'Metric (kg, cm)', 'ecreate-calculators' ); ?></option>
									<option value="imperial" <?php selected( $settings['units'], 'imperial' ); ?>><?php esc_html_e( 'Imperial (lb, ft/in)', 'ecreate-calculators' ); ?></option>
								</select>
								<input type="hidden" name="eccalc[unit_switch]" value="no"/>
								<label class="eccalc-inline">
									<input type="checkbox" name="eccalc[unit_switch]" value="yes" <?php checked( $settings['unit_switch'], 'yes' ); ?>/>
									<?php esc_html_e( 'Let visitors switch units', 'ecreate-calculators' ); ?>
								</label>
								<p class="eccalc-help"><?php esc_html_e( 'Used by the health calculators. Money calculators ignore this.', 'ecreate-calculators' ); ?></p>
							</td>
						</tr>
						<?php endif; ?>
					</table>
				</div>

				<div class="eccalc-card eccalc-panel" id="eccalc-tab-parts" role="tabpanel" aria-labelledby="eccalc-tab-link-parts">
					<p class="eccalc-help"><?php esc_html_e( 'Turn off anything you do not need. A single calculator can turn it back on.', 'ecreate-calculators' ); ?></p>
					<p class="eccalc-toggles">
						<input type="hidden" name="eccalc[show_sliders]" value="no"/>
						<label class="eccalc-toggle"><input type="checkbox" name="eccalc[show_sliders]" value="yes" <?php checked( $settings['show_sliders'], 'yes' ); ?>/> <?php esc_html_e( 'Sliders under each field', 'ecreate-calculators' ); ?></label>
						<input type="hidden" name="eccalc[show_chart]" value="no"/>
						<label class="eccalc-toggle"><input type="checkbox" name="eccalc[show_chart]" value="yes" <?php checked( $settings['show_chart'], 'yes' ); ?>/> <?php esc_html_e( 'Chart', 'ecreate-calculators' ); ?></label>
						<input type="hidden" name="eccalc[show_breakdown]" value="no"/>
						<label class="eccalc-toggle"><input type="checkbox" name="eccalc[show_breakdown]" value="yes" <?php checked( $settings['show_breakdown'], 'yes' ); ?>/> <?php esc_html_e( 'Breakdown table', 'ecreate-calculators' ); ?></label>
					</p>
				</div>

				<div class="eccalc-card eccalc-panel" id="eccalc-tab-wording" role="tabpanel" aria-labelledby="eccalc-tab-link-wording">
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="eccalc-disclaimer"><?php esc_html_e( 'Small print', 'ecreate-calculators' ); ?></label></th>
							<td>
								<input type="text" class="large-text" id="eccalc-disclaimer" name="eccalc[disclaimer]" value="<?php echo esc_attr( $settings['disclaimer'] ); ?>"/>
								<p class="eccalc-help"><?php esc_html_e( 'Shown under the result. Leave empty to hide it.', 'ecreate-calculators' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="eccalc-cta-text"><?php esc_html_e( 'Button', 'ecreate-calculators' ); ?></label></th>
							<td>
								<input type="text" class="regular-text" id="eccalc-cta-text" name="eccalc[cta_text]" value="<?php echo esc_attr( $settings['cta_text'] ); ?>" placeholder="<?php esc_attr_e( 'Talk to us', 'ecreate-calculators' ); ?>"/>
								<input type="url" class="regular-text" name="eccalc[cta_url]" value="<?php echo esc_attr( $settings['cta_url'] ); ?>" placeholder="https://"/>
								<input type="hidden" name="eccalc[cta_new_tab]" value="no"/>
								<label class="eccalc-inline">
									<input type="checkbox" name="eccalc[cta_new_tab]" value="yes" <?php checked( $settings['cta_new_tab'], 'yes' ); ?>/>
									<?php esc_html_e( 'Open in a new tab', 'ecreate-calculators' ); ?>
								</label>
								<p class="eccalc-help"><?php esc_html_e( 'Both fields are needed for the button to appear. Use it to send people to your enquiry or booking page.', 'ecreate-calculators' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="eccalc-card eccalc-panel" id="eccalc-tab-howto" role="tabpanel" aria-labelledby="eccalc-tab-link-howto">
					<h3><?php esc_html_e( 'How to add a calculator', 'ecreate-calculators' ); ?></h3>
					<p class="eccalc-help"><?php esc_html_e( 'These follow the calculator chosen above the preview.', 'ecreate-calculators' ); ?></p>

					<p><strong><?php esc_html_e( 'Any editor', 'ecreate-calculators' ); ?></strong><br/>
						<?php esc_html_e( 'Paste this shortcode anywhere a shortcode works, including Classic Editor, widgets and most page builders:', 'ecreate-calculators' ); ?></p>
					<p><code class="eccalc-code" data-code="shortcode">[ecreate_calculator type="<?php echo esc_attr( $eccalc_first ); ?>"]</code></p>
					<p><strong><?php esc_html_e( 'Block editor', 'ecreate-calculators' ); ?></strong><br/>
						<?php esc_html_e( 'Add the Calculator block and pick the calculator in the sidebar.', 'ecreate-calculators' ); ?></p>
					<p><strong><?php esc_html_e( 'Elementor', 'ecreate-calculators' ); ?></strong><br/>
						<?php esc_html_e( 'Drag the Calculator widget from the Ecreate section. It appears only when Elementor is active.', 'ecreate-calculators' ); ?></p>
					<p><strong><?php esc_html_e( 'Theme file', 'ecreate-calculators' ); ?></strong><br/>
						<code class="eccalc-code" data-code="tag">&lt;?php eccalc_calculator( '<?php echo esc_attr( $eccalc_first ); ?>' ); ?&gt;</code></p>
					<p class="eccalc-help"><?php esc_html_e( 'Every setting on this page can be set on a single calculator as a shortcode attribute, for example currency_symbol="EUR".', 'ecreate-calculators' ); ?></p>

					<details class="eccalc-list">
						<summary>
							<?php
							printf(
								/* translators: %d: how many calculators there are. */
								esc_html( _n( 'Every calculator (%d)', 'Every calculator (%d)', count( $calculators ), 'ecreate-calculators' ) ),
								count( $calculators )
							);
							?>
							<span class="eccalc-list-hint"><?php esc_html_e( 'shortcodes', 'ecreate-calculators' ); ?></span>
						</summary>
					<table class="eccalc-shortcodes">
						<tbody>
							<?php foreach ( $calculators as $eccalc_list_id => $eccalc_list ) : ?>
								<tr>
									<th scope="row"><?php echo esc_html( $eccalc_list['label'] ); ?></th>
									<td><code class="eccalc-code">[ecreate_calculator type="<?php echo esc_attr( $eccalc_list_id ); ?>"]</code></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					</details>

					<?php $eccalc_more = Eccalc_More_Plugins::get( 'ecreate-calculators' ); ?>
					<div class="eccalc-more">
						<h3><?php esc_html_e( 'More free plugins by Ecreate', 'ecreate-calculators' ); ?></h3>
						<?php if ( $eccalc_more ) : ?>
							<ul>
								<?php foreach ( $eccalc_more as $eccalc_plugin ) : ?>
									<li>
										<a href="<?php echo esc_url( Eccalc_More_Plugins::plugin_url( $eccalc_plugin['slug'] ) ); ?>"><?php echo esc_html( $eccalc_plugin['name'] ); ?></a>
										<?php if ( '' !== $eccalc_plugin['description'] ) : ?>
											<br/><span><?php echo esc_html( $eccalc_plugin['description'] ); ?></span>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<p><a href="<?php echo esc_url( Eccalc_More_Plugins::all_plugins_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See all our plugins', 'ecreate-calculators' ); ?></a></p>
					</div>
				</div>

				<div class="eccalc-save-bar">
					<button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Save settings', 'ecreate-calculators' ); ?></button>
					<span class="eccalc-help"><?php esc_html_e( 'Saves every tab at once.', 'ecreate-calculators' ); ?></span>
					<?php // Asked only once somebody has set the plugin up, never on a first visit. ?>
					<?php if ( $saved || $settings != $eccalc_defaults ) : // phpcs:ignore Universal.Operators.StrictComparisons.LooseNotEqual -- key order and number types may differ. ?>
						<span class="eccalc-help eccalc-review">
							<?php
							printf(
								/* translators: 1: opening link tag, 2: closing link tag. */
								esc_html__( 'Is this useful? %1$sLeave a review%2$s, so other people can find the plugin.', 'ecreate-calculators' ),
								'<a href="https://wordpress.org/support/plugin/ecreate-calculators/reviews/#new-post" target="_blank" rel="noopener noreferrer">',
								'</a>'
							);
							?>
						</span>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</form>
</div>
