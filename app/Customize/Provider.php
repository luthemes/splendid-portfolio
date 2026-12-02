<?php
/**
 * Customize service provider.
 *
 * Bootstraps the customize component.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio\Customize;

use Backdrop\Core\ServiceProvider;
use SplendidPortfolio\Customize\Home\Component as HomeComponent;

/**
 * Customize service provider.
 *
 * @since  0.0.1
 * @access public
 */
class Provider extends ServiceProvider {

	/**
	 * Binds customize component to the container.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function register(): void {

		$this->app->singleton( HomeComponent::class, function() {
			return new HomeComponent();
		} );

		$this->app->singleton( Component::class, function() {
			return new Component( [ HomeComponent::class ] );
		} );
	}

	/**
	 * Bootstrap the customize component.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function boot(): void {
		// The filters must be in place before the customizer registers its components.
		( new Defaults() )->boot();

		$this->app->resolve( Component::class )->boot();
	}
}
