<?php
if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class SnS_List_Usage extends WP_List_Table {

	/**
	 * Scripts n Styles data of the listed posts, by post ID.
	 * @var array
	 */
	private $sns_data = array();

	function ajax_user_can() {
		return current_user_can( 'unfiltered_html' ) && current_user_can( 'manage_options' );
	}

	function column_default( $post, $column_name ) {
		switch ( $column_name ) {
			case 'status':
				return esc_html( $post->post_status );
			case 'ID':
			case 'post_type':
				return esc_html( $post->$column_name );
			case 'script_data':
				return $this->list_used( $this->sns_data[ $post->ID ], 'scripts', array(
					'scripts_in_head' => __( 'Scripts (head)', 'scripts-n-styles' ),
					'scripts'         => __( 'Scripts', 'scripts-n-styles' ),
					'enqueue_scripts' => __( 'Enqueued Scripts', 'scripts-n-styles' ),
				) );
			case 'style_data':
				return $this->list_used( $this->sns_data[ $post->ID ], 'styles', array(
					'classes_mce'  => __( 'TinyMCE Formats', 'scripts-n-styles' ),
					'styles'       => __( 'Styles', 'scripts-n-styles' ),
					'classes_post' => __( 'Post Classes', 'scripts-n-styles' ),
					'classes_body' => __( 'Body Classes', 'scripts-n-styles' ),
				) );
			case 'html_data':
				return $this->list_used( $this->sns_data[ $post->ID ], 'html', array(
					'html_in_head'   => __( 'HTML (head)', 'scripts-n-styles' ),
					'html_in_footer' => __( 'HTML (footer)', 'scripts-n-styles' ),
				) );
			case 'shortcodes':
				$return = '';
				if ( ! empty( $this->sns_data[ $post->ID ]['shortcodes'] ) ) {
					foreach ( array_keys( $this->sns_data[ $post->ID ]['shortcodes'] ) as $name ) {
						$return .= '<div>' . esc_html( $name ) . '</div>';
					}
				}
				return $return;
			default:
				return '';
		}
	}

	/**
	 * Lists the labels of the fields that have a value.
	 * @param array  $data   The post's Scripts n Styles data.
	 * @param string $group  Key of the group of fields in $data.
	 * @param array  $labels Labels, by field.
	 * @return string
	 */
	function list_used( $data, $group, $labels ) {
		$return = '';
		foreach ( $labels as $field => $label ) {
			if ( ! empty( $data[ $group ][ $field ] ) ) {
				$return .= '<div>' . esc_html( $label ) . '</div>';
			}
		}
		return $return;
	}

	function column_title( $post ) {
		$title     = _draft_or_post_title( $post );
		$edit_link = get_edit_post_link( $post->ID );

		if ( $edit_link ) {
			$title = sprintf( '<a class="row-title" href="%s">%s</a>', esc_url( $edit_link ), $title );
		}

		return '<strong>' . $title . _post_states( $post, false ) . '</strong>';
	}

	function handle_row_actions( $post, $column_name, $primary ) {
		$edit_link = get_edit_post_link( $post->ID );
		if ( $column_name !== $primary || ! $edit_link ) {
			return parent::handle_row_actions( $post, $column_name, $primary );
		}
		return $this->row_actions( array(
			'edit' => sprintf( '<a href="%s">%s</a>', esc_url( $edit_link ), __( 'Edit' ) ),
		) );
	}

	function get_columns() {
		$columns = array(
			'title'       => __( 'Title' ),
			'ID'          => __( 'ID' ),
			'status'      => __( 'Status' ),
			'post_type'   => __( 'Post Type', 'scripts-n-styles' ),
			'script_data' => __( 'Script Data', 'scripts-n-styles' ),
			'style_data'  => __( 'Style Data', 'scripts-n-styles' ),
			'html_data'   => __( 'HTML Data', 'scripts-n-styles' ),
			'shortcodes'  => __( 'Shortcodes', 'scripts-n-styles' ),
		);

		return $columns;
	}

	function prepare_items() {
		$screen_id = get_current_screen()->id;
		$per_page  = $this->get_items_per_page( str_replace( '-', '_', "{$screen_id}_per_page" ) );

		$this->_column_headers = array(
			$this->get_columns(),
			array(),
			$this->get_sortable_columns(),
		);

		/**
		 * Get Relavent Posts.
		 */
		$posts = get_posts( array(
			'numberposts' => -1,
			'post_type'   => array_diff( get_post_types(), array( 'revision' ) ), // 'any' would skip types excluded from search.
			'post_status' => 'any',
			'orderby'     => 'ID',
			'order'       => 'ASC',
			'meta_key'    => '_SnS',
		) );

		$items = $this->_add_meta_data( $posts );

		$total_items = count( $items );

		/**
		 * Reduce items to current page's posts.
		 */
		$this->items = array_slice(
			$items,
			( ( $this->get_pagenum() - 1 ) * $per_page ),
			$per_page
		);

		$this->set_pagination_args( compact( 'total_items', 'per_page' ) );
	}

	/**
	 * Collects the Scripts n Styles data of each post, and leaves out posts without any.
	 */
	function _add_meta_data( $posts ) {
		$items = array();
		foreach ( $posts as $post ) {
			$SnS = get_post_meta( $post->ID, '_SnS', true );
			$SnS = is_array( $SnS ) ? array_filter( $SnS ) : array();
			if ( ! empty( $SnS ) ) {
				$this->sns_data[ $post->ID ] = $SnS;

				$items[] = $post;
			}
		}
		return $items;
	}
}
