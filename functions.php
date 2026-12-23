<?php
/**
 * Recto theme.
 *
 * The look lives in theme.json, styles/ and assets/theme.css.
 * This file only holds what blocks can't do alone.
 */

defined( 'ABSPATH' ) || exit;

/** The three sections of the site: category slug => name. Category slugs match page slugs. */
const GC_SECTIONS = array(
	'writing'     => 'Writing',
	'projects'    => 'Projects',
	'client-work' => 'Client work',
);

/** Project statuses: slug => name. */
const GC_STATUSES = array(
	'live'        => 'Live',
	'in-progress' => 'In progress',
	'archived'    => 'Archived',
);

/* -------------------------------------------------------------------------
 * Setup
 * ---------------------------------------------------------------------- */

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'assets/theme.css' );
		remove_theme_support( 'core-block-patterns' );

		// WordPress swaps emoji for images from s.w.org. This site makes no outside requests.
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'gc-theme', get_theme_file_uri( 'assets/theme.css' ), array(), wp_get_theme()->get( 'Version' ) );
	}
);

add_action(
	'init',
	static function () {
		register_taxonomy(
			'gc_status',
			'post',
			array(
				'labels'            => array(
					'name'          => __( 'Project status', 'recto' ),
					'singular_name' => __( 'Status', 'recto' ),
					'add_new_item'  => __( 'Add status', 'recto' ),
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'status' ),
			)
		);

		register_post_meta(
			'post',
			'gc_number',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'gc_format_number',
				'auth_callback'     => static fn( $allowed, $key, $post_id ) => current_user_can( 'edit_post', $post_id ),
			)
		);

		register_block_pattern_category( 'gc-pages', array( 'label' => __( 'Recto: pages', 'recto' ) ) );
		register_block_pattern_category( 'gc-parts', array( 'label' => __( 'Recto: parts', 'recto' ) ) );

		// Styles that need more than theme.json can say. Their CSS is in assets/theme.css.
		$styles = array(
			'core/query'     => array(
				'register'        => __( 'Register', 'recto' ),
				'register-client' => __( 'Client register', 'recto' ),
			),
			'core/paragraph' => array( 'arrow' => __( 'Arrow link', 'recto' ) ),
			'core/read-more' => array( 'arrow' => __( 'Arrow link', 'recto' ) ),
			'core/buttons'   => array( 'links' => __( 'Link list', 'recto' ) ),
			'core/table'     => array( 'colophon' => __( 'Colophon', 'recto' ) ),
		);
		foreach ( $styles as $block => $variants ) {
			foreach ( $variants as $name => $label ) {
				register_block_style( $block, compact( 'name', 'label' ) );
			}
		}

		register_block_bindings_source(
			'gc/entry-number',
			array(
				'label'              => __( 'Entry number', 'recto' ),
				'uses_context'       => array( 'postId' ),
				'get_value_callback' => static function ( $args, $block ) {
					$number = get_post_meta( $block->context['postId'] ?? get_the_ID(), 'gc_number', true );
					return '' === (string) $number ? '' : esc_html( ( $args['prefix'] ?? '' ) . $number );
				},
			)
		);

		register_block_bindings_source(
			'gc/entry-count',
			array(
				'label'              => __( 'Number of entries', 'recto' ),
				'get_value_callback' => static function ( $args ) {
					$term  = get_term_by( 'slug', $args['section'] ?? '', 'category' );
					$count = $term ? (int) $term->count : 0;
					return esc_html( $count . ' ' . ( 1 === $count ? $args['one'] ?? 'entry' : $args['many'] ?? 'entries' ) );
				},
			)
		);

		// "Updated 2 Dec 2026". With scope "site", the date anything on the site last changed.
		register_block_bindings_source(
			'gc/updated',
			array(
				'label'              => __( 'Last updated', 'recto' ),
				'uses_context'       => array( 'postId' ),
				'get_value_callback' => static function ( $args, $block ) {
					$date = 'site' === ( $args['scope'] ?? '' )
						? mysql2date( 'j M Y', get_lastpostmodified( 'blog' ) )
						: get_the_modified_date( 'j M Y', $block->context['postId'] ?? null );
					/* translators: %s: date. */
					return $date ? esc_html( sprintf( __( 'Updated %s', 'recto' ), $date ) ) : '';
				},
			)
		);

		register_block_type(
			'gc/contents',
			array(
				'api_version'     => 3,
				'title'           => __( 'Contents', 'recto' ),
				'description'     => __( 'Lists the H2 headings of an essay.', 'recto' ),
				'category'        => 'theme',
				'icon'            => 'list-view',
				'uses_context'    => array( 'postId' ),
				'supports'        => array(
					'autoRegister' => true,
					'html'         => false,
				),
				'render_callback' => 'gc_render_contents',
			)
		);
	}
);

add_action(
	'enqueue_block_editor_assets',
	static function () {
		wp_enqueue_script(
			'gc-entry-number',
			get_theme_file_uri( 'assets/entry-number.js' ),
			array( 'wp-blocks', 'wp-components', 'wp-core-data', 'wp-data', 'wp-editor', 'wp-element', 'wp-i18n', 'wp-plugins' ),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
);

/* -------------------------------------------------------------------------
 * Activation: categories, statuses and one menu. Never overwrites anything.
 * ---------------------------------------------------------------------- */

add_action(
	'after_switch_theme',
	static function () {
		foreach ( GC_SECTIONS as $slug => $name ) {
			if ( ! get_term_by( 'slug', $slug, 'category' ) ) {
				wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			}
		}
		foreach ( GC_STATUSES as $slug => $name ) {
			if ( ! get_term_by( 'slug', $slug, 'gc_status' ) ) {
				wp_insert_term( $name, 'gc_status', array( 'slug' => $slug ) );
			}
		}
		if ( ! gc_menu_id() ) {
			$links = array( 'About' => home_url( '/about/' ), 'Contact' => home_url( '/contact/' ) );
			foreach ( array_reverse( GC_SECTIONS ) as $slug => $name ) {
				$links = array( $name => home_url( "/$slug/" ) ) + $links;
			}
			$items = '';
			foreach ( $links as $label => $url ) {
				$items .= sprintf( "<!-- wp:navigation-link %s /-->\n", wp_json_encode( array( 'label' => $label, 'url' => $url, 'kind' => 'custom' ), JSON_UNESCAPED_SLASHES ) );
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'wp_navigation',
					'post_status'  => 'publish',
					'post_title'   => 'Main menu',
					'post_content' => $items,
				)
			);
			update_option( 'gc_menu_id', $id );
		}
		flush_rewrite_rules();
	}
);

/** The menu shown in the band, or 0 if it was deleted. */
function gc_menu_id(): int {
	$id = (int) get_option( 'gc_menu_id' );
	return $id && 'publish' === get_post_status( $id ) ? $id : 0;
}

/** Category ID for a section, for the Query Loops in patterns. */
function gc_section_id( string $slug ): int {
	$term = get_term_by( 'slug', $slug, 'category' );
	return $term ? (int) $term->term_id : 0;
}

/* -------------------------------------------------------------------------
 * Entry numbers: given once, at first publish, per section.
 * ---------------------------------------------------------------------- */

/** "7" => "007". Anything without digits => "". */
function gc_format_number( $value ): string {
	$digits = preg_replace( '/\D/', '', (string) $value );
	return '' === $digits ? '' : str_pad( ltrim( $digits, '0' ), 3, '0', STR_PAD_LEFT );
}

/** The section slug a post belongs to, or ''. */
function gc_section_of( int $post_id ): string {
	$slugs = wp_list_pluck( get_the_category( $post_id ), 'slug' );
	foreach ( array_keys( GC_SECTIONS ) as $section ) {
		if ( in_array( $section, $slugs, true ) ) {
			return $section;
		}
	}
	return '';
}

add_action(
	'wp_after_insert_post',
	static function ( $post_id, $post ) {
		if ( 'post' !== $post->post_type || 'publish' !== $post->post_status || get_post_meta( $post_id, 'gc_number', true ) ) {
			return;
		}
		$section = gc_section_of( $post_id );
		if ( ! $section ) {
			return;
		}
		$ids = get_posts(
			array(
				'post_status'         => 'any',
				'numberposts'         => -1,
				'fields'              => 'ids',
				'category_name'       => $section,
				'meta_key'            => 'gc_number',
				'ignore_sticky_posts' => true,
			)
		);
		$max = 0;
		foreach ( $ids as $id ) {
			$max = max( $max, (int) get_post_meta( $id, 'gc_number', true ) );
		}
		update_post_meta( $post_id, 'gc_number', (string) ( $max + 1 ) );
	},
	10,
	2
);

// An empty value never wipes a number: the editor can send one from a stale tab.
add_filter(
	'update_post_metadata',
	static function ( $check, $post_id, $key, $value ) {
		return 'gc_number' === $key && '' === $value && get_post_meta( $post_id, $key, true ) ? true : $check;
	},
	10,
	4
);

/* -------------------------------------------------------------------------
 * Templates
 * ---------------------------------------------------------------------- */

// Projects and client work open as a project sheet, unless a template was picked by hand.
add_filter(
	'single_template_hierarchy',
	static function ( $templates ) {
		$post_id = get_queried_object_id();
		if ( ! get_page_template_slug( $post_id ) && in_array( gc_section_of( $post_id ), array( 'projects', 'client-work' ), true ) ) {
			array_unshift( $templates, 'single-project-sheet.php' );
		}
		return $templates;
	}
);

// The Posts page normally ignores its own content and shows the home template. If a layout with
// a list was built on it, show that page instead, so it looks the same whatever Settings > Reading says.
add_action(
	'parse_query',
	static function ( $query ) {
		if ( ! $query->is_main_query() || ! $query->is_posts_page || $query->is_feed ) {
			return;
		}
		$page_id = (int) get_option( 'page_for_posts' );
		if ( ! has_block( 'core/query', $page_id ) ) {
			return;
		}
		$query->is_home       = false;
		$query->is_posts_page = false;
		$query->is_page       = true;
		$query->is_singular   = true;
		// Ask for the page by ID: WordPress skips the Posts page when it is asked for by name.
		$query->set( 'pagename', '' );
		$query->set( 'page_id', 0 );
		$query->set( 'p', $page_id );
		$query->set( 'post_type', 'page' );
	}
);

// The homepage gets the home template, whatever its address. Any other page whose layout
// brings its own title gets the full-width section template.
add_filter(
	'page_template_hierarchy',
	static function ( $templates ) {
		if ( has_block( 'core/post-title', get_queried_object_id() ) ) {
			array_splice( $templates, -1, 0, is_front_page() ? 'page-home.php' : 'page-section.php' );
		}
		return $templates;
	}
);

/* -------------------------------------------------------------------------
 * Small changes to core block output
 * ---------------------------------------------------------------------- */

// Mark the section in the band on its page, and on the entries inside it.
add_filter(
	'render_block_core/navigation-link',
	static function ( $html, $block ) {
		$url = $block['attrs']['url'] ?? '';
		if ( ! $url || str_contains( $url, '#' ) || str_contains( $html, 'aria-current' ) ) {
			return $html;
		}
		$path = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		$here = trailingslashit( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ) );

		$is_page    = $path === $here;
		$section    = is_singular( 'post' ) ? gc_section_of( get_queried_object_id() ) : ( is_category() ? get_queried_object()->slug : '' );
		$is_section = $section && basename( $path ) === $section;
		if ( ! $is_page && ! $is_section ) {
			return $html;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		$tags->next_tag( 'li' );
		$tags->add_class( 'current-menu-item' );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'aria-current', $is_page ? 'page' : 'true' );
		}
		return $tags->get_updated_html();
	},
	10,
	2
);

// Category links carry their section letter, status links their status, for the bullets and tags.
add_filter(
	'render_block_core/post-terms',
	static function ( $html, $block, $instance ) {
		$taxonomy = $block['attrs']['term'] ?? '';
		$terms    = get_the_terms( $instance->context['postId'] ?? 0, $taxonomy );
		if ( ! in_array( $taxonomy, array( 'category', 'gc_status' ), true ) || ! is_array( $terms ) ) {
			return $html;
		}
		$by_url = array();
		foreach ( $terms as $term ) {
			$by_url[ get_term_link( $term ) ] = $term;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( 'a' ) ) {
			$term = $by_url[ html_entity_decode( (string) $tags->get_attribute( 'href' ) ) ] ?? null;
			if ( $term && 'category' === $taxonomy ) {
				$tags->set_attribute( 'data-letter', mb_strtoupper( mb_substr( $term->name, 0, 1 ) ) );
			} elseif ( $term ) {
				$tags->add_class( 'is-' . $term->slug );
			}
		}
		return $tags->get_updated_html();
	},
	10,
	3
);

// Show an excerpt only when one was written. No automatic first-paragraph copies.
add_filter(
	'render_block_core/post-excerpt',
	static function ( $html, $block, $instance ) {
		return has_excerpt( $instance->context['postId'] ?? 0 ) ? $html : '';
	},
	10,
	3
);

// "9 minutes" => "9 min read".
add_filter(
	'render_block_core/post-time-to-read',
	static fn( $html ) => preg_replace( '/ minutes?(?=<)/', ' min read', $html )
);

// Footnotes get a "Notes" label that the contents list can link to.
add_filter(
	'render_block_core/footnotes',
	static function ( $html ) {
		return $html ? '<div class="gc-notes" id="notes"><p class="gc-label">' . esc_html__( 'Notes', 'recto' ) . '</p>' . $html . '</div>' : '';
	}
);

/* -------------------------------------------------------------------------
 * Contents list
 * ---------------------------------------------------------------------- */

/** A unique id for a heading: its slug, with -2, -3 for repeats. */
function gc_heading_id( string $text, array &$seen ): string {
	$slug          = sanitize_title( wp_strip_all_tags( $text ) ) ?: 'section';
	$seen[ $slug ] = ( $seen[ $slug ] ?? 0 ) + 1;
	return $seen[ $slug ] > 1 ? "$slug-{$seen[ $slug ]}" : $slug;
}

/** Calls $callback( attributes, inner HTML, id ) for each H2 and returns the new HTML. */
function gc_map_h2( string $html, callable $callback ): string {
	// Ids already on the page are taken. "notes" belongs to the footnotes.
	preg_match_all( '/\sid="([^"]+)"/', $html, $used );
	$seen = array_fill_keys( array( ...$used[1], 'notes' ), 1 );
	return (string) preg_replace_callback(
		'#<h2\b([^>]*)>(.*?)</h2>#is',
		static function ( $m ) use ( &$seen, $callback ) {
			$id = preg_match( '/\sid="([^"]+)"/', $m[1], $found ) ? $found[1] : gc_heading_id( $m[2], $seen );
			return $callback( $m[1], $m[2], $id, $m[0] );
		},
		$html
	);
}

add_filter(
	'render_block_core/post-content',
	static function ( $html ) {
		return gc_map_h2(
			$html,
			static fn( $attrs, $inner, $id, $full ) => preg_match( '/\sid="/', $attrs ) ? $full : sprintf( '<h2 id="%s"%s>%s</h2>', esc_attr( $id ), $attrs, $inner )
		);
	}
);

function gc_render_contents( $attributes, $content, $block ): string {
	$post  = get_post( $block->context['postId'] ?? null );
	$items = '';
	if ( $post && ! post_password_required( $post ) ) {
		gc_map_h2(
			$post->post_content,
			static function ( $attrs, $inner, $id ) use ( &$items ) {
				$items .= sprintf( '<li><a href="#%s">%s</a></li>', esc_attr( $id ), esc_html( html_entity_decode( wptexturize( wp_strip_all_tags( $inner ) ) ) ) );
				return '';
			}
		);
		if ( $items && has_block( 'core/footnotes', $post ) && get_post_meta( $post->ID, 'footnotes', true ) ) {
			$items .= '<li class="is-notes"><a href="#notes">' . esc_html__( 'Notes', 'recto' ) . '</a></li>';
		}
	}
	if ( ! $items ) {
		// In the editor, say what goes here. On the site, show nothing.
		return defined( 'REST_REQUEST' ) && REST_REQUEST ? '<p class="gc-label">' . esc_html__( 'Contents: the H2 headings of the essay', 'recto' ) . '</p>' : '';
	}
	return sprintf(
		'<nav %s><p class="gc-label">%s</p><ol>%s</ol></nav>',
		get_block_wrapper_attributes( array( 'class' => 'gc-contents', 'aria-label' => __( 'Contents', 'recto' ) ) ),
		esc_html__( 'Contents', 'recto' ),
		$items
	);
}
