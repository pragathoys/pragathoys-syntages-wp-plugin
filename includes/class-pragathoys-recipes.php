<?php
/**
 * Main plugin class for recipe management.
 */
class Pragathoys_Recipes {

	protected static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public static function activate() {
		self::instance();
		self::$instance->register_recipe_post_type();
		self::$instance->register_recipe_taxonomies();
		self::$instance->create_default_categories();
		flush_rewrite_rules();
	}

	public static function deactivate() {
		flush_rewrite_rules();
	}

	public function __construct() {
		add_action( 'init', array( $this, 'register_recipe_post_type' ) );
		add_action( 'init', array( $this, 'register_recipe_taxonomies' ) );
		add_action( 'init', array( $this, 'register_shortcodes' ) );
		add_action( 'init', array( $this, 'handle_recipe_actions' ) );
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'handle_ingredient_admin_actions' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	public function register_recipe_post_type() {
		$labels = array(
			'name'               => _x( 'Recipes', 'Post type general name', 'pragathoys-recipes' ),
			'singular_name'      => _x( 'Recipe', 'Post type singular name', 'pragathoys-recipes' ),
			'menu_name'          => __( 'Recipes', 'pragathoys-recipes' ),
			'name_admin_bar'     => __( 'Recipe', 'pragathoys-recipes' ),
			'add_new'            => __( 'Add New', 'pragathoys-recipes' ),
			'add_new_item'       => __( 'Add New Recipe', 'pragathoys-recipes' ),
			'new_item'           => __( 'New Recipe', 'pragathoys-recipes' ),
			'edit_item'          => __( 'Edit Recipe', 'pragathoys-recipes' ),
			'view_item'          => __( 'View Recipe', 'pragathoys-recipes' ),
			'all_items'          => __( 'All Recipes', 'pragathoys-recipes' ),
			'search_items'       => __( 'Search Recipes', 'pragathoys-recipes' ),
			'not_found'          => __( 'No recipes found.', 'pragathoys-recipes' ),
			'not_found_in_trash' => __( 'No recipes found in trash.', 'pragathoys-recipes' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'capability_type'    => 'post',
			'has_archive'        => true,
			'rewrite'            => array( 'slug' => 'recipes' ),
			'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
			'show_in_rest'       => true,
			'menu_icon'          => 'dashicons-carrot',
			'can_export'         => true,
			'query_var'          => true,
			'publicly_queryable' => true,
		);

		register_post_type( 'recipe', $args );
	}

	public function register_recipe_taxonomies() {
		register_taxonomy( 'recipe_category', 'recipe', array(
			'labels'            => array(
				'name'          => __( 'Food Categories', 'pragathoys-recipes' ),
				'singular_name' => __( 'Food Category', 'pragathoys-recipes' ),
			),
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'recipe-category' ),
		) );

		register_taxonomy( 'recipe_cuisine', 'recipe', array(
			'labels'            => array(
				'name'          => __( 'Cuisines', 'pragathoys-recipes' ),
				'singular_name' => __( 'Cuisine', 'pragathoys-recipes' ),
			),
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'recipe-cuisine' ),
		) );

		register_taxonomy( 'recipe_course', 'recipe', array(
			'labels'            => array(
				'name'          => __( 'Courses', 'pragathoys-recipes' ),
				'singular_name' => __( 'Course', 'pragathoys-recipes' ),
			),
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'recipe-course' ),
		) );

		register_taxonomy( 'recipe_difficulty', 'recipe', array(
			'labels'            => array(
				'name'          => __( 'Difficulties', 'pragathoys-recipes' ),
				'singular_name' => __( 'Difficulty', 'pragathoys-recipes' ),
			),
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'recipe-difficulty' ),
		) );

		register_taxonomy( 'recipe_ingredient', 'recipe', array(
			'labels'            => array(
				'name'          => __( 'Ingredients', 'pragathoys-recipes' ),
				'singular_name' => __( 'Ingredient', 'pragathoys-recipes' ),
			),
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'recipe-ingredient' ),
		) );
	}

	public function register_shortcodes() {
		add_shortcode( 'pragathoys_recipe_dashboard', array( $this, 'render_dashboard_shortcode' ) );
		add_shortcode( 'pragathoys_recipe_search', array( $this, 'render_search_shortcode' ) );
	}

	public function enqueue_assets() {
		wp_enqueue_style( 'pragathoys-recipes-style', PRAGATHOYS_RECIPES_PLUGIN_URL . 'assets/pragathoys-recipes.css', array(), '1.0.0' );
		wp_enqueue_script( 'pragathoys-recipes-script', PRAGATHOYS_RECIPES_PLUGIN_URL . 'assets/pragathoys-recipes.js', array(), '1.0.0', true );
	}

	public function enqueue_admin_assets() {
		$screen = get_current_screen();
		if ( $screen && 'recipe_page_pragathoys-ingredients' === $screen->id ) {
			wp_enqueue_style( 'pragathoys-recipes-style', PRAGATHOYS_RECIPES_PLUGIN_URL . 'assets/pragathoys-recipes.css', array(), '1.0.0' );
		}
	}

	public function register_admin_menu() {
		add_submenu_page( 'edit.php?post_type=recipe', __( 'Recipe Ingredients', 'pragathoys-recipes' ), __( 'Ingredients', 'pragathoys-recipes' ), 'manage_options', 'pragathoys-ingredients', array( $this, 'render_ingredient_admin_page' ) );
		add_submenu_page( 'edit.php?post_type=recipe', __( 'Suggested Ingredients', 'pragathoys-recipes' ), __( 'Suggested Ingredients', 'pragathoys-recipes' ), 'manage_options', 'pragathoys-suggested-ingredients', array( $this, 'render_suggested_ingredients_admin_page' ) );
	}

	public function render_dashboard_shortcode( $atts = array() ) {
		if ( ! is_user_logged_in() ) {
			return '<p>' . esc_html__( 'Please log in to manage your recipes.', 'pragathoys-recipes' ) . '</p>';
		}

		$editing_recipe = null;
		if ( ! empty( $_GET['edit_recipe'] ) ) {
			$recipe_id = absint( wp_unslash( $_GET['edit_recipe'] ) );
			$recipe = get_post( $recipe_id );
			if ( $recipe && 'recipe' === $recipe->post_type && ( current_user_can( 'manage_options' ) || intval( $recipe->post_author ) === get_current_user_id() ) ) {
				$editing_recipe = $recipe;
			}
		}

		$categories = get_terms( array( 'taxonomy' => 'recipe_category', 'hide_empty' => false ) );
		$cuisines = get_terms( array( 'taxonomy' => 'recipe_cuisine', 'hide_empty' => false ) );
		$courses = get_terms( array( 'taxonomy' => 'recipe_course', 'hide_empty' => false ) );
		$difficulties = get_terms( array( 'taxonomy' => 'recipe_difficulty', 'hide_empty' => false ) );
		$approved_ingredients = $this->get_approved_ingredients();
		$pending_requests = $this->get_pending_ingredient_requests();

		ob_start();
		include PRAGATHOYS_RECIPES_PLUGIN_DIR . 'templates/dashboard.php';
		return ob_get_clean();
	}

	public function render_search_shortcode( $atts = array() ) {
		$filters = array(
			'keyword'            => isset( $_GET['pragathoys_keyword'] ) ? sanitize_text_field( wp_unslash( $_GET['pragathoys_keyword'] ) ) : '',
			'food_category'      => isset( $_GET['pragathoys_food_category'] ) ? absint( wp_unslash( $_GET['pragathoys_food_category'] ) ) : 0,
			'cooking_time'       => isset( $_GET['pragathoys_cooking_time'] ) ? absint( wp_unslash( $_GET['pragathoys_cooking_time'] ) ) : 0,
			'ingredient_filter'  => isset( $_GET['pragathoys_ingredient_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['pragathoys_ingredient_filter'] ) ) : '',
			'user'               => isset( $_GET['pragathoys_user'] ) ? absint( wp_unslash( $_GET['pragathoys_user'] ) ) : 0,
			'estimated_cost'     => isset( $_GET['pragathoys_estimated_cost'] ) ? floatval( wp_unslash( $_GET['pragathoys_estimated_cost'] ) ) : 0,
		);

		$results = $this->search_recipes( $filters );
		$categories = get_terms( array( 'taxonomy' => 'recipe_category', 'hide_empty' => false ) );
		$users = get_users( array( 'who' => 'authors' ) );

		ob_start();
		include PRAGATHOYS_RECIPES_PLUGIN_DIR . 'templates/recipe-search.php';
		return ob_get_clean();
	}

	public function handle_recipe_actions() {
		if ( empty( $_POST['pragathoys_recipe_action'] ) || empty( $_POST['pragathoys_recipe_nonce'] ) ) {
			return;
		}

		if ( ! is_user_logged_in() ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pragathoys_recipe_nonce'] ) ), 'pragathoys_recipe_form' ) ) {
			return;
		}

		$action = sanitize_key( wp_unslash( $_POST['pragathoys_recipe_action'] ) );
		$recipe_id = ! empty( $_POST['recipe_id'] ) ? absint( wp_unslash( $_POST['recipe_id'] ) ) : 0;
		$current_user_id = get_current_user_id();

		if ( 'save_recipe' === $action ) {
			$title = sanitize_text_field( wp_unslash( $_POST['recipe_title'] ) );
			if ( empty( $title ) ) {
				$title = __( 'Untitled Recipe', 'pragathoys-recipes' );
			}

			$description = isset( $_POST['recipe_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['recipe_description'] ) ) : '';
			$steps = isset( $_POST['recipe_steps'] ) ? wp_kses_post( wp_unslash( $_POST['recipe_steps'] ) ) : '';
			if ( empty( $steps ) ) {
				$steps = isset( $_POST['recipe_prepare_text'] ) ? wp_kses_post( wp_unslash( $_POST['recipe_prepare_text'] ) ) : '';
			}
			if ( empty( $steps ) ) {
				$steps = isset( $_POST['recipe_prepare'] ) ? wp_kses_post( wp_unslash( $_POST['recipe_prepare'] ) ) : '';
			}

			$post_data = array(
				'post_title'   => $title,
				'post_type'    => 'recipe',
				'post_status'  => 'draft',
				'post_author'  => $current_user_id,
				'post_excerpt' => $description,
				'post_content' => $steps,
			);

			if ( $recipe_id ) {
				$existing_recipe = get_post( $recipe_id );
				if ( ! $existing_recipe || ! current_user_can( 'edit_post', $recipe_id ) ) {
					return;
				}
				$post_data['ID'] = $recipe_id;
				$post_id = wp_update_post( $post_data, true );
			} else {
				$post_id = wp_insert_post( $post_data, true );
			}

			if ( ! is_wp_error( $post_id ) ) {
				$this->save_recipe_meta( $post_id, $_POST );
				$this->set_recipe_taxonomies( $post_id, $_POST );
				$this->handle_featured_image_upload( $post_id, $_FILES );
				$this->queue_new_ingredients_as_suggestions( $post_id, $_POST, $current_user_id );
				$this->redirect_back( array( 'recipe_saved' => 1, 'edit_recipe' => $post_id ) );
			}
		}

		if ( 'suggest_ingredient' === $action ) {
			$ingredient_name = isset( $_POST['ingredient_request_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ingredient_request_name'] ) ) : '';
			if ( $ingredient_name ) {
				$this->submit_ingredient_request( $ingredient_name, $current_user_id );
			}
			$this->redirect_back( array( 'ingredient_requested' => 1 ) );
		}

		if ( 'toggle_publish' === $action ) {
			if ( $recipe_id && current_user_can( 'edit_post', $recipe_id ) ) {
				$recipe = get_post( $recipe_id );
				$new_status = 'publish' === $recipe->post_status ? 'draft' : 'publish';
				wp_update_post( array( 'ID' => $recipe_id, 'post_status' => $new_status ) );
				$this->redirect_back( array( 'status_changed' => 1 ) );
			}
		}

		if ( 'delete_recipe' === $action ) {
			if ( $recipe_id && current_user_can( 'edit_post', $recipe_id ) ) {
				wp_delete_post( $recipe_id, true );
				$this->redirect_back( array( 'recipe_deleted' => 1 ) );
			}
		}
	}

	public function handle_ingredient_admin_actions() {
		if ( ! is_admin() || empty( $_POST['pragathoys_ingredient_admin_nonce'] ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pragathoys_ingredient_admin_nonce'] ) ), 'pragathoys_ingredient_admin' ) ) {
			return;
		}

		$action = sanitize_key( wp_unslash( $_POST['pragathoys_ingredient_action'] ) );

		if ( 'add_ingredient' === $action ) {
			$name = sanitize_text_field( wp_unslash( $_POST['ingredient_name'] ) );
			if ( $name ) {
				wp_insert_term( $name, 'recipe_ingredient', array( 'slug' => sanitize_title( $name ) ) );
			}
		}

		if ( 'approve_request' === $action ) {
			$request_id = sanitize_key( wp_unslash( $_POST['request_id'] ) );
			$requests = $this->get_pending_ingredient_requests();
			if ( isset( $requests[ $request_id ] ) ) {
				$ingredient_name = $requests[ $request_id ]['name'];
				wp_insert_term( $ingredient_name, 'recipe_ingredient', array( 'slug' => sanitize_title( $ingredient_name ) ) );
				$user_id = intval( $requests[ $request_id ]['user_id'] );
				unset( $requests[ $request_id ] );
				update_option( 'pragathoys_recipe_pending_ingredients', $requests );
				if ( $user_id ) {
					$user = get_userdata( $user_id );
					if ( $user && ! empty( $user->user_email ) ) {
						wp_mail(
							$user->user_email,
							__( 'Your ingredient suggestion was approved', 'pragathoys-recipes' ),
							sprintf( __( 'The ingredient "%s" has been approved and is now available for recipes.', 'pragathoys-recipes' ), $ingredient_name )
						);
					}
				}
			}
		}

		if ( 'disapprove_request' === $action ) {
			$request_id = sanitize_key( wp_unslash( $_POST['request_id'] ) );
			$requests = $this->get_pending_ingredient_requests();
			if ( isset( $requests[ $request_id ] ) ) {
				$requests[ $request_id ]['status'] = 'disapproved';
				update_option( 'pragathoys_recipe_pending_ingredients', $requests );
			}
		}

		if ( 'delete_request' === $action ) {
			$request_id = sanitize_key( wp_unslash( $_POST['request_id'] ) );
			$requests = $this->get_pending_ingredient_requests();
			unset( $requests[ $request_id ] );
			update_option( 'pragathoys_recipe_pending_ingredients', $requests );
		}

		if ( 'delete_ingredient_term' === $action ) {
			$term_id = absint( wp_unslash( $_POST['term_id'] ) );
			if ( $term_id ) {
				wp_delete_term( $term_id, 'recipe_ingredient' );
			}
		}

		$redirect_page = 'pragathoys-ingredients';
		if ( in_array( $action, array( 'approve_request', 'disapprove_request', 'delete_request' ), true ) ) {
			$redirect_page = 'pragathoys-suggested-ingredients';
		}

		wp_safe_redirect( admin_url( 'edit.php?post_type=recipe&page=' . $redirect_page ) );
		exit;
	}

	public function save_recipe_meta( $post_id, $data ) {
		$description = isset( $data['recipe_description'] ) ? sanitize_textarea_field( wp_unslash( $data['recipe_description'] ) ) : '';
		$prep_time = isset( $data['recipe_prep_time'] ) ? absint( wp_unslash( $data['recipe_prep_time'] ) ) : 0;
		$cook_time = isset( $data['recipe_cook_time'] ) ? absint( wp_unslash( $data['recipe_cook_time'] ) ) : 0;
		$total_time = isset( $data['recipe_total_time'] ) ? absint( wp_unslash( $data['recipe_total_time'] ) ) : 0;
		$servings = isset( $data['recipe_servings'] ) ? absint( wp_unslash( $data['recipe_servings'] ) ) : 0;
		$difficulty = isset( $data['recipe_difficulty'] ) ? sanitize_text_field( wp_unslash( $data['recipe_difficulty'] ) ) : '';
		$calories = isset( $data['recipe_calories'] ) ? absint( wp_unslash( $data['recipe_calories'] ) ) : 0;
		$steps = isset( $data['recipe_steps'] ) ? wp_kses_post( wp_unslash( $data['recipe_steps'] ) ) : '';
		$nutrition = array();
		$nutrition_fields = array( 'protein', 'fat', 'saturated_fat', 'carbohydrates', 'sugar', 'fiber', 'sodium' );
		foreach ( $nutrition_fields as $field ) {
			$nutrition[ $field ] = isset( $data[ 'recipe_' . $field ] ) ? floatval( wp_unslash( $data[ 'recipe_' . $field ] ) ) : 0;
		}

		$ingredient_rows = array();
		if ( ! empty( $data['ingredient_amount'] ) && is_array( $data['ingredient_amount'] ) ) {
			foreach ( $data['ingredient_amount'] as $index => $amount ) {
				$ingredient_name = isset( $data['ingredient_name'][ $index ] ) ? sanitize_text_field( wp_unslash( $data['ingredient_name'][ $index ] ) ) : '';
				$unit = isset( $data['ingredient_unit'][ $index ] ) ? sanitize_text_field( wp_unslash( $data['ingredient_unit'][ $index ] ) ) : '';
				$notes = isset( $data['ingredient_notes'][ $index ] ) ? sanitize_text_field( wp_unslash( $data['ingredient_notes'][ $index ] ) ) : '';
				if ( empty( $amount ) && empty( $ingredient_name ) && empty( $unit ) && empty( $notes ) ) {
					continue;
				}
				$ingredient_rows[] = array(
					'amount'   => sanitize_text_field( wp_unslash( $amount ) ),
					'unit'     => $unit,
					'name'     => $ingredient_name,
					'notes'    => $notes,
				);
			}
		}

		update_post_meta( $post_id, '_pragathoys_description', $description );
		update_post_meta( $post_id, '_pragathoys_prep_time', $prep_time );
		update_post_meta( $post_id, '_pragathoys_cook_time', $cook_time );
		update_post_meta( $post_id, '_pragathoys_total_time', $total_time );
		update_post_meta( $post_id, '_pragathoys_servings', $servings );
		update_post_meta( $post_id, '_pragathoys_difficulty', $difficulty );
		update_post_meta( $post_id, '_pragathoys_calories', $calories );
		update_post_meta( $post_id, '_pragathoys_steps', preg_split( '/\r\n|\r|\n/', trim( $steps ) ) );
		update_post_meta( $post_id, '_pragathoys_ingredient_rows', $ingredient_rows );
		update_post_meta( $post_id, '_pragathoys_nutrition', $nutrition );
	}

	public function set_recipe_taxonomies( $post_id, $data ) {
		if ( ! empty( $data['recipe_tags'] ) ) {
			$tags = array_filter( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $data['recipe_tags'] ) ) ) ) );
			if ( ! empty( $tags ) ) {
				wp_set_post_terms( $post_id, $tags, 'recipe_tag' );
			}
		}

		if ( ! empty( $data['recipe_category'] ) ) {
			$category_ids = array_map( 'absint', (array) $data['recipe_category'] );
			wp_set_post_terms( $post_id, $category_ids, 'recipe_category' );
		}

		if ( ! empty( $data['recipe_cuisine'] ) ) {
			$cuisine_ids = array_map( 'absint', (array) $data['recipe_cuisine'] );
			wp_set_post_terms( $post_id, $cuisine_ids, 'recipe_cuisine' );
		}

		if ( ! empty( $data['recipe_course'] ) ) {
			$course_ids = array_map( 'absint', (array) $data['recipe_course'] );
			wp_set_post_terms( $post_id, $course_ids, 'recipe_course' );
		}

		if ( ! empty( $data['recipe_difficulty'] ) ) {
			$difficulty_terms = array_map( 'absint', (array) $data['recipe_difficulty'] );
			wp_set_post_terms( $post_id, $difficulty_terms, 'recipe_difficulty' );
		}
	}

	public function handle_featured_image_upload( $post_id, $files ) {
		if ( empty( $files['recipe_featured_image']['name'] ) ) {
			return;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$attachment_id = media_handle_upload( 'recipe_featured_image', $post_id );
		if ( ! is_wp_error( $attachment_id ) ) {
			set_post_thumbnail( $post_id, $attachment_id );
		}
	}

	public function redirect_back( $params = array() ) {
		$redirect_to = home_url( add_query_arg( $params, wp_unslash( $_SERVER['REQUEST_URI'] ) ) );
		wp_safe_redirect( $redirect_to );
		exit;
	}

	public function create_default_categories() {
		$defaults = array( 'Breakfast', 'Lunch', 'Dinner', 'Dessert', 'Drinks' );
		foreach ( $defaults as $name ) {
			if ( ! term_exists( $name, 'recipe_category' ) ) {
				wp_insert_term( $name, 'recipe_category' );
			}
		}
	}

	public function get_approved_ingredients() {
		$terms = get_terms( array(
			'taxonomy'   => 'recipe_ingredient',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		) );
		if ( is_wp_error( $terms ) ) {
			return array();
		}
		return $terms;
	}

	public function get_pending_ingredient_requests() {
		$requests = get_option( 'pragathoys_recipe_pending_ingredients', array() );
		if ( ! is_array( $requests ) ) {
			$requests = array();
		}
		$pending_requests = array();
		foreach ( $requests as $id => $request ) {
			if ( isset( $request['status'] ) && 'pending' === $request['status'] ) {
				$pending_requests[ $id ] = $request;
			}
		}
		return $pending_requests;
	}

	public function submit_ingredient_request( $ingredient_name, $user_id ) {
		$requests = $this->get_pending_ingredient_requests();
		if ( term_exists( $ingredient_name, 'recipe_ingredient' ) ) {
			return;
		}
		foreach ( $requests as $request ) {
			if ( strcasecmp( $request['name'], $ingredient_name ) === 0 ) {
				return;
			}
		}
		$request_id = 'req-' . uniqid();
		$requests[ $request_id ] = array(
			'name'         => $ingredient_name,
			'status'       => 'pending',
			'user_id'      => $user_id,
			'submitted_at' => current_time( 'mysql' ),
		);
		update_option( 'pragathoys_recipe_pending_ingredients', $requests );
	}

	public function queue_new_ingredients_as_suggestions( $post_id, $data, $user_id ) {
		if ( empty( $data['ingredient_name'] ) || ! is_array( $data['ingredient_name'] ) ) {
			return;
		}

		foreach ( $data['ingredient_name'] as $ingredient_name ) {
			$ingredient_name = sanitize_text_field( wp_unslash( $ingredient_name ) );
			if ( empty( $ingredient_name ) ) {
				continue;
			}
			if ( term_exists( $ingredient_name, 'recipe_ingredient' ) ) {
				continue;
			}
			$this->submit_ingredient_request( $ingredient_name, $user_id );
		}
	}

	public function get_current_user_recipes() {
		$user_id = get_current_user_id();
		$args = array(
			'post_type'      => 'recipe',
			'post_status'    => array( 'draft', 'publish' ),
			'author'         => $user_id,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);

		$query = new WP_Query( $args );
		$recipes = $query->posts;
		wp_reset_postdata();
		return $recipes;
	}

	public function get_all_recipes() {
		$args = array(
			'post_type'      => 'recipe',
			'post_status'    => array( 'draft', 'publish' ),
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);

		$query = new WP_Query( $args );
		$recipes = $query->posts;
		wp_reset_postdata();
		return $recipes;
	}

	public function get_dashboard_stats( $user_id = 0 ) {
		$user_id = $user_id ? $user_id : get_current_user_id();
		$args = array(
			'post_type'      => 'recipe',
			'author'         => $user_id,
			'post_status'    => array( 'draft', 'publish' ),
			'posts_per_page' => -1,
		);

		$query = new WP_Query( $args );
		$stats = array(
			'total'     => 0,
			'published' => 0,
			'draft'     => 0,
		);

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$stats['total']++;
				if ( 'publish' === get_post_status() ) {
					$stats['published']++;
				} else {
					$stats['draft']++;
				}
			}
		}

		wp_reset_postdata();
		return $stats;
	}

	public function search_recipes( $filters ) {
		$args = array(
			'post_type'      => 'recipe',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);

		if ( ! empty( $filters['keyword'] ) ) {
			$args['s'] = $filters['keyword'];
		}

		$meta_query = array();
		if ( ! empty( $filters['cooking_time'] ) ) {
			$meta_query[] = array(
				'key'     => '_pragathoys_cook_time',
				'value'   => $filters['cooking_time'],
				'compare' => '<=',
				'type'    => 'NUMERIC',
			);
		}

		if ( ! empty( $filters['estimated_cost'] ) ) {
			$meta_query[] = array(
				'key'     => '_pragathoys_estimated_cost',
				'value'   => $filters['estimated_cost'],
				'compare' => '<=',
				'type'    => 'NUMERIC',
			);
		}

		if ( ! empty( $filters['ingredient_filter'] ) ) {
			$meta_query[] = array(
				'key'     => '_pragathoys_ingredient_rows',
				'value'   => $filters['ingredient_filter'],
				'compare' => 'LIKE',
			);
		}

		if ( ! empty( $meta_query ) ) {
			$args['meta_query'] = $meta_query;
		}

		$tax_query = array();
		if ( ! empty( $filters['food_category'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'recipe_category',
				'field'    => 'term_id',
				'terms'    => $filters['food_category'],
			);
		}

		if ( ! empty( $tax_query ) ) {
			$args['tax_query'] = $tax_query;
		}

		if ( ! empty( $filters['user'] ) ) {
			$args['author'] = $filters['user'];
		}

		$query = new WP_Query( $args );
		$results = $query->posts;
		wp_reset_postdata();
		return $results;
	}

	public function render_ingredient_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$requests = $this->get_pending_ingredient_requests();
		$ingredients = $this->get_approved_ingredients();
		include PRAGATHOYS_RECIPES_PLUGIN_DIR . 'templates/admin-ingredients.php';
	}

	public function render_suggested_ingredients_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$requests = $this->get_pending_ingredient_requests();
		$ingredients = $this->get_approved_ingredients();
		include PRAGATHOYS_RECIPES_PLUGIN_DIR . 'templates/admin-suggested-ingredients.php';
	}
}
