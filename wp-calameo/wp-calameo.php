<?php
/*
Plugin Name: WP Calameo
Description: Embed Calameo publications & miniCalameo in a shortcode
Version: 2.1.9
Requires at least: 3.6
Requires PHP: 5.6
Author: Calameo
Author URI: https://www.calameo.com
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

/*
Copyright 2009-2026 Calameo  (email : contact@calameo.com)

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Calameo {
	public function __construct() {
		add_shortcode( 'calameo', array( $this, 'calameo_shortcode' ) );
	}

	public function calameo_shortcode( $attributes ) {
		$attributes = shortcode_atts(
			array(
				'allowminiskin'       => '',
				'authid'			  => '',
				'apikey'              => '',
				'clickto'             => 'public',
				'clicktarget'         => '_self',
				'clicktourl'          => '',
				'code'                => '',
				'expires'             => '',
				'height'              => '400',
				'hidelinks'           => false,
				'ip'                  => '',
				'lang'				  => '',
				'locales'             => '',
				'mobiledirect'        => '',
				'mode'                => '',
				'page'                => '',
				'pagefxopacity'       => '',
				'pagefxopacityonzoom' => '',
				'showsharemenu'       => '',
				'signature'           => '',
				'skinurl'             => '',
				'styleurl'            => '',
				'title'               => 'View this publication on Calam&eacute;o',
				'url'                 => '',
				'view'                => '',
				'volume'              => '',
				'wmode'               => '',
				'width'               => '100%',
			), $attributes, 'calameo'
		);

		$attributes['showsharemenu'] = ( $attributes['showsharemenu'] == '' || $attributes['showsharemenu'] === '1' || $attributes['showsharemenu'] === 'true' ) ? 'true' : 'false';

		// Language
		$language = preg_match( '/^([a-z]+)/i', get_bloginfo( 'language' ), $regs );

		$languages = array(
			'en' => 'en',
			'fr' => 'fr',
			'es' => 'es',
			'de' => 'de',
			'it' => 'it',
			'pt' => 'pt',
			'ru' => 'ru',
		);

		if ( empty( $attributes['lang'] ) && ! empty( $language ) && ! empty( $languages[ $regs[0] ] ) ) {
			$attributes['lang'] = $languages[ $regs[0] ];
		}

		// Prepare viewer and link URLs
		$book_url    = 'https://calameo.com/books/' . rawurlencode( $attributes['code'] ) . ( ! empty( $attributes['authid'] ) ? '?authid=' . rawurlencode( $attributes['authid'] ) : '' );
		$home_url    = 'https://calameo.com';
		$publish_url = 'https://calameo.com/upload';
		$browse_url  = 'https://calameo.com/browse/weekly/?o=7&w=DESC';
		$viewer_url  = 'https://v.calameo.com/';

		// Preparing Flashvars
		$flashvars  = 'bkcode=' . rawurlencode( $attributes['code'] );
		$flashvars .= '&amp;language=' . rawurlencode( $attributes['lang'] );
		$flashvars .= '&amp;page=' . rawurlencode( $attributes['page'] );
		$flashvars .= '&amp;showsharemenu=' . rawurlencode( $attributes['showsharemenu'] );

		switch ( $attributes['mode'] ) {
			case 'mini':
				if ( empty( $attributes['width'] ) ) {
					$attributes['width'] = '240';
				}
				if ( empty( $attributes['height'] ) ) {
					$attributes['height'] = '150';
				}
				if ( empty( $attributes['clickto'] ) ) {
					$attributes['clickto'] = 'public';
				}
				if ( empty( $attributes['clicktarget'] ) ) {
					$attributes['clicktarget'] = '_self';
				}
				if ( empty( $attributes['clicktourl'] ) ) {
					$attributes['clicktourl'] = '';
				}
				if ( empty( $attributes['autoflip'] ) ) {
					$attributes['autoflip'] = '0';
				}
				if ( empty( $attributes['wmode'] ) ) {
					$attributes['wmode'] = 'transparent';
				}

				$flashvars .= '&amp;clickTo=' . rawurlencode( $attributes['clickto'] );
				$flashvars .= '&amp;clickTarget=' . rawurlencode( $attributes['clicktarget'] );
				$flashvars .= '&amp;clickToUrl=' . rawurlencode( $attributes['clicktourl'] );
				$flashvars .= '&amp;autoFlip=' . max( 0, intval( $attributes['autoflip'] ) );
				$flashvars .= '&amp;mode=mini';

				break;
			case 'viewer':
				$flashvars .= '&amp;mode=viewer';
				if ( ! empty( $attributes['mobiledirect'] ) ) {
					$flashvars .= '&amp;mobiledirect=' . rawurlencode( $attributes['mobiledirect'] );
				}
			default:
				if ( empty( $attributes['width'] ) ) {
					$attributes['width'] = '100%';
				}
				if ( empty( $attributes['height'] ) ) {
					$attributes['height'] = '400';
				}

				break;
		}

		if ( ! empty( $attributes['authid'] ) ) {
			$flashvars .= '&amp;authid=' . rawurlencode( $attributes['authid'] );
		}
		if ( ! empty( $attributes['view'] ) ) {
			$flashvars .= '&amp;view=' . rawurlencode( $attributes['view'] );
		}
		if ( ! empty( $attributes['wmode'] ) ) {
			$flashvars .= '&amp;wmode=' . rawurlencode( $attributes['wmode'] );
		}
		if ( ! empty( $attributes['allowminiskin'] ) ) {
			$flashvars .= '&amp;allowminiskin=' . rawurlencode( $attributes['allowminiskin'] );
		}
		if ( ! empty( $attributes['skinurl'] ) ) {
			$flashvars .= '&amp;skinurl=' . rawurlencode( $attributes['skinurl'] );
		}
		if ( ! empty( $attributes['styleurl'] ) ) {
			$flashvars .= '&amp;styleurl=' . rawurlencode( $attributes['styleurl'] );
		}
		if ( ! empty( $attributes['shareurl'] ) ) {
			$flashvars .= '&amp;shareurl=' . rawurlencode( $attributes['shareurl'] );
		}
		if ( ! empty( $attributes['locales'] ) ) {
			$flashvars .= '&amp;locales=' . rawurlencode( $attributes['locales'] );
		}
		if ( ! empty( $attributes['volume'] ) ) {
			$flashvars .= '&amp;volume=' . rawurlencode( $attributes['volume'] );
		}
		if ( ! empty( $attributes['pagefxopacity'] ) ) {
			$flashvars .= '&amp;pagefxopacity=' . rawurlencode( $attributes['pagefxopacity'] );
		}
		if ( ! empty( $attributes['pagefxopacityonzoom'] ) ) {
			$flashvars .= '&amp;pagefxopacityonzoom=' . rawurlencode( $attributes['pagefxopacityonzoom'] );
		}
		if ( ! empty( $attributes['ip'] ) ) {
			$flashvars .= '&amp;ip=' . rawurlencode( $attributes['ip'] );
		}
		if ( ! empty( $attributes['apikey'] ) ) {
			$flashvars .= '&amp;apikey=' . rawurlencode( $attributes['apikey'] );
		}
		if ( ! empty( $attributes['expires'] ) ) {
			$flashvars .= '&amp;expires=' . rawurlencode( $attributes['expires'] );
		}
		if ( ! empty( $attributes['signature'] ) ) {
			$flashvars .= '&amp;signature=' . rawurlencode( $attributes['signature'] );
		}
		// Sizes and units: only accept a number, optionally followed by "px" or "%"
		$attributes['width']  = $this->sanitize_size( $attributes['width'], '100%' );
		$attributes['height'] = $this->sanitize_size( $attributes['height'], '400' );

		$attributes['widthUnit'] = ( strpos( $attributes['width'], '%' ) ) ? '' : 'px';
		$attributes['heightUnit'] = ( strpos( $attributes['height'], '%' ) ) ? '' : 'px';

		// Generate HTML embed code
		$html = '<div style="' . esc_attr(
					empty( $attributes['styles'] )
					?
					'text-align: center; width:' . $attributes['width'] . $attributes['widthUnit'] . '; margin: 12px auto;'
					:
					$attributes['styles']
				) . '">';

		if ( empty( $attributes['hidelinks'] ) ) {
			$html .= '<div style="margin: 4px 0px;"><a href="' . esc_attr($book_url) . '">' . esc_html($attributes['title']) . '</a></div>';
		}

		$html .= '<iframe src="' . esc_attr( $viewer_url . '?' . $flashvars ) . '" width="' . esc_attr($attributes['width']) . '" height="' . esc_attr($attributes['height']) . '" style="' . esc_attr(
			'width:' . $attributes['width'] . $attributes['widthUnit'] . ';height:' . $attributes['height'] . $attributes['heightUnit']
		) . '" frameborder="0" scrolling="no" allowtransparency allowfullscreen></iframe>';

		if ( empty( $attributes['hidelinks'] ) ) {
			$html .= '<div style="margin: 4px 0px; font-size: 90%;"><a rel="nofollow" href="' . esc_attr($publish_url) . '">Publish</a> at <a href="' . esc_attr($home_url) . '">Calam&eacute;o</a> or <a href="' . esc_attr($browse_url) . '">browse</a> the library.</div>';
		}

		$html .= '</div>';

		return $html;
	}

	private function sanitize_size( $value, $fallback ) {
		$value = trim( (string) $value );

		if ( preg_match( '/^(\d+(?:\.\d+)?)\s*(px|%)?$/i', $value, $matches ) ) {
			return $matches[1] . ( isset( $matches[2] ) && '%' === $matches[2] ? '%' : '' );
		}

		return $fallback;
	}
}

// Load the class on plugins_loaded hook
add_action( 'plugins_loaded', 'load_calameo_plugin' );
function load_calameo_plugin() {
	new WP_Calameo();
}
