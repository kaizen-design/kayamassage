<?php
/**
 * Kaya_Nav_Walker
 * Outputs plain <a> tags matching our HTML structure.
 * Adds 'active' class to the current page link.
 */
class Kaya_Nav_Walker extends Walker_Nav_Menu {

    public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
        $item    = $data_object;
        $classes = empty( $item->classes ) ? [] : (array) $item->classes;
        $active  = in_array( 'current-menu-item', $classes ) ||
                   in_array( 'current-menu-ancestor', $classes ) ||
                   in_array( 'current-page-ancestor', $classes );

        $output .= sprintf(
            '<a href="%s"%s>%s</a>',
            esc_url( $item->url ),
            $active ? ' class="active"' : '',
            esc_html( $item->title )
        );
    }

    // Suppress <li> wrappers — nav__links uses flex <div>
    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_el( &$output, $data_object, $depth = 0, $args = null ) {}
}

/**
 * Fallback when no menu is assigned — renders hardcoded links.
 */
function kaya_nav_fallback(): void {
    $pages = [
        'services'     => 'Services',
        'about'        => 'About',
        'blog'         => 'Blog',
        'contact'      => 'Contact',
    ];
    foreach ( $pages as $slug => $label ) {
        $page = get_page_by_path( $slug );
        $url  = $page ? get_permalink( $page ) : home_url( "/{$slug}/" );
        printf(
            '<a href="%s"%s>%s</a>',
            esc_url( $url ),
            ( is_page( $slug ) ? ' class="active"' : '' ),
            esc_html( $label )
        );
    }
}
