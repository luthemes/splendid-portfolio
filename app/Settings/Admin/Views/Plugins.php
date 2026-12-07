<?php
/**
 * Plugins Settings View.
 *
 * Displays the plugins view (tab) on the settings page.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio\Settings\Admin\Views;

use SplendidPortfolio\Settings\PluginManager\Plugins as PluginCollection;

/**
 * Plugins settings view class.
 *
 * @since  0.0.1
 * @access public
 */
class Plugins extends View {

	/**
	 * Collection of plugins.
	 *
	 * @since  0.0.1
	 * @access protected
	 * @var    PluginCollection
	 */
	protected $plugins;

	/**
	 * Returns the view name/ID.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return string
	 */
	public function name() {
		return 'plugins';
	}

	/**
	 * Returns the internationalized, human-readable view label.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return string
	 */
	public function label() {
		return __( 'Plugins', 'splendid-portfolio' );
	}

	/**
	 * Called on the `admin_init` hook and should be used to register plugin
	 * settings via the Settings API.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function register() {

		// Register plugins.
		add_action( 'splendid-portfolio/settings/admin/view/plugins/register', [ $this, 'registerDefaultPlugins' ] );
	}

	/**
	 * Called on the `load-{$page}` hook when the view is booted. Use this
	 * to add any actions or filters needed.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function boot() {
		$this->plugins = new PluginCollection();

		do_action( 'splendid-portfolio/settings/admin/view/plugins/register', $this->plugins );
	}

	/**
	 * Registers default settings sections.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  PluginCollection  $plugins
	 * @return void
	 */
	public function registerDefaultPlugins( PluginCollection $plugins ) {

		$contents = file_get_contents( get_parent_theme_file_path( 'config/plugins.json' ) );
		$config   = json_decode( $contents, true );

		if ( ! is_array( $config ) ) {
			$config = [];
		}

		// Active plugins are stored as file paths, e.g.
		// `regenerate-thumbnails/regenerate-thumbnails.php`, while the
		// config in `config/plugins.json` is keyed by slug, e.g.
		// `regenerate-thumbnails`. Normalise both sides to the slug
		// (the first path segment) before comparing, otherwise an active
		// recommended plugin is never removed from the config and is
		// shown twice: once blank, once from the config.
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$active_plugins = get_option( 'active_plugins', [] );

		// On multisite, also include network-activated plugins.
		if ( is_multisite() ) {
			$active_plugins = array_merge(
				$active_plugins,
				array_keys( (array) get_site_option( 'active_sitewide_plugins', [] ) )
			);
		}

		$active_plugins = array_unique( (array) $active_plugins );

		// Add all active plugins to the collection, keyed by slug and
		// populated from the plugin's own headers so the card has a
		// title, description and author instead of rendering blank.
		foreach ( $active_plugins as $plugin ) {
			$slug = $this->pluginSlug( $plugin );

			$data = get_plugin_data( WP_PLUGIN_DIR . '/' . $plugin, false, false );

			$plugins->add( $slug, [
				'label'        => $data['Name'] ?? $slug,
				'author'       => $data['AuthorName'] ?? '',
				'description'  => $data['Description'] ?? '',
				// Link to the plugin's own page so an active plugin
				// still gets a useful button instead of none.
				'download_url' => $data['PluginURI'] ?? '',
			] );

			// Remove the active plugin from the recommended config so
			// it is not added a second time below.
			unset( $config[ $slug ] );
		}

		// Add all plugins from the config.
		foreach ( $config as $slug => $options ) {
			$plugins->add( $slug, is_array( $options ) ? $options : [] );
		}
	}

	/**
	 * Returns the slug for an active-plugin file path.
	 *
	 * `regenerate-thumbnails/regenerate-thumbnails.php` becomes
	 * `regenerate-thumbnails`; a single-file plugin such as
	 * `hello.php` becomes `hello`.
	 *
	 * @since  0.0.1
	 * @access protected
	 * @param  string  $plugin  Active-plugin file path.
	 * @return string
	 */
	protected function pluginSlug( $plugin ) {

		$slug = explode( '/', $plugin, 2 )[0];

		return pathinfo( $slug, PATHINFO_FILENAME );
	}

	/**
	 * Renders the settings page.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function template() { ?>

		<div class="plugin-browser">
			<div class="plugins wp-clearfix">
				<?php foreach ( $this->plugins as $plugin ) : ?>
					<?php $plugin->displayCard() ?>
				<?php endforeach ?>
			</div>
		</div>
	<?php }
}
