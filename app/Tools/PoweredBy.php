<?php
/**
 * Powered By Text Class.
 *
 * A simple class for randomly displaying a "powered by..." line of text in the
 * theme footer.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio\Tools;

/**
 * Powered by class.
 *
 * @since  0.0.1
 * @access public
 */
class PoweredBy {

	/**
	 * Returns an array of all the powered by quotes.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return array
	 */
	public static function all() {

		return apply_filters( 'splendid-portfolio/poweredby/collection', [
			esc_html__( 'Powered by heart and soul.', 'splendid-portfolio' ),
			esc_html__( 'Powered by crazy ideas and passion.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the thing that holds all things together in the universe.', 'splendid-portfolio' ),
			esc_html__( 'Powered by love.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the vast and endless void.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the code of a maniac.', 'splendid-portfolio' ),
			esc_html__( 'Powered by peace and understanding.', 'splendid-portfolio' ),
			esc_html__( 'Powered by coffee.', 'splendid-portfolio' ),
			esc_html__( 'Powered by sleepness nights.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the love of all things.', 'splendid-portfolio' ),
			esc_html__( 'Powered by something greater than myself.', 'splendid-portfolio' ),
			esc_html__( 'Powered by whispers from the future.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the fusion of technology and dreams.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the strength found in kindness.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the melodies of the unseen world.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the courage of the unheard voices.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the beauty of the human spirit.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the quest for eternal wisdom.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the energy of uncharted galaxies.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the magic hidden in plain sight.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the legacy of the ancients.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the dance between light and darkness.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the touch of the morning sun.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the secrets of the deep ocean.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the echoes of laughter and joy.', 'splendid-portfolio' ),
			esc_html__( 'Powered by the relentless pursuit of truth.', 'splendid-portfolio' ),
		] );
	}

	/**
	 * Displays a random powered by quote.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public static function display() {

		echo esc_html( static::render() );
	}

	/**
	 * Returns a random powered by quote.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return string
	 */
	public static function render() {

		$collection = static::all();

		return $collection[ array_rand( $collection, 1 ) ];
	}
}
