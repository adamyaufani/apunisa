<?php
/**
 * Mega menu header (desktop). Menu dengan minimal APU_MEGA_MIN submenu tampil sebagai panel selebar header:
 * pengantar di kiri (dari kutipan halaman menu itu), submenu dengan keterangan pendek di kanan.
 * Menu atasnya menjadi tombol yang membuka panel saat diklik (main.js); halaman induknya dibuka lewat "Buka halaman" di panel.
 * Diatur dari Tampilan > Menu, tanpa coding: kelas CSS "mega" memaksa mega menu, "no-mega" mematikannya.
 * Keterangan diambil dari kolom Deskripsi item menu, lalu dari kutipan halaman atau deskripsi kategori.
 * Menu lain tetap tautan dengan dropdown biasa. Menu ponsel (drawer) tidak memakai walker ini.
 */
defined( 'ABSPATH' ) || exit;

const APU_MEGA_MIN = 3;

/** Keterangan pendek item menu. */
function apu_menu_desc( $item ) {
	$d = trim( (string) $item->description );
	if ( ! $d && 'post_type' === $item->type && ! post_password_required( (int) $item->object_id ) ) {
		$d = get_the_excerpt( (int) $item->object_id );
	} elseif ( ! $d && 'taxonomy' === $item->type ) {
		$d = term_description( (int) $item->object_id );
	}
	return trim( wp_strip_all_tags( (string) $d ) );
}

class Apu_Mega_Walker extends Walker_Nav_Menu {
	private $kids   = array();
	private $parent = null;

	public function walk( $elements, $max_depth, ...$args ) {
		$this->kids = array();
		foreach ( $elements as $e ) {
			$this->kids[ (int) $e->menu_item_parent ] = ( $this->kids[ (int) $e->menu_item_parent ] ?? 0 ) + 1;
		}
		return parent::walk( $elements, $max_depth, ...$args );
	}

	private function is_mega( $item ) {
		$n = $item ? ( $this->kids[ (int) $item->ID ] ?? 0 ) : 0;
		if ( ! $n || in_array( 'no-mega', (array) $item->classes, true ) ) {
			return false;
		}
		return $n >= APU_MEGA_MIN || in_array( 'mega', (array) $item->classes, true );
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		if ( 0 === $depth ) {
			$this->parent = $data_object;
			if ( $this->is_mega( $data_object ) ) {
				$data_object->classes[] = 'mega';
			}
		}
		$el = '';
		parent::start_el( $el, $data_object, $depth, $args, $current_object_id );
		if ( 0 === $depth && $this->is_mega( $data_object ) ) {
			$el = preg_replace( '#<a\b[^>]*>(.*?)</a>#s', '<button type="button" class="mega-toggle" aria-expanded="false" aria-controls="mega-' . (int) $data_object->ID . '">$1</button>', $el, 1 );
		}
		if ( 1 === $depth && $this->is_mega( $this->parent ) ) {
			$desc = apu_menu_desc( $data_object );
			$pos  = strrpos( $el, '</a>' );
			if ( $desc && false !== $pos ) {
				$el = substr_replace( $el, '<span class="mega-desc">' . esc_html( wp_trim_words( $desc, 14, '…' ) ) . '</span></a>', $pos, 4 );
			}
		}
		$output .= $el;
	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === $depth && $this->is_mega( $this->parent ) ) {
			$p    = $this->parent;
			$n    = $this->kids[ (int) $p->ID ];
			$desc = apu_menu_desc( $p );
			$output .= '<div class="mega-panel" id="mega-' . (int) $p->ID . '"><div class="wrap mega-in"><div class="mega-intro">';
			$output .= '<p class="mega-title">' . esc_html( $p->title ) . '</p>';
			$output .= $desc ? '<p>' . esc_html( $desc ) . '</p>' : '';
			$output .= $p->url && '#' !== $p->url ? '<a class="link" href="' . esc_url( $p->url ) . '">Buka halaman ' . esc_html( $p->title ) . '</a>' : '';
			$output .= '</div><ul class="sub-menu mega-list' . ( $n > 6 ? ' mega-3' : '' ) . '">';
			return;
		}
		parent::start_lvl( $output, $depth, $args );
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === $depth && $this->is_mega( $this->parent ) ) {
			$output .= '</ul></div></div>';
			return;
		}
		parent::end_lvl( $output, $depth, $args );
	}
}
