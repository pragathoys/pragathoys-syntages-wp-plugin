<?php
$stats = $this->get_dashboard_stats();
$recipes = current_user_can( 'manage_options' ) ? $this->get_all_recipes() : $this->get_current_user_recipes();
$selected_terms = $editing_recipe ? wp_get_post_terms( $editing_recipe->ID, 'recipe_category', array( 'fields' => 'ids' ) ) : array();
$selected_cuisines = $editing_recipe ? wp_get_post_terms( $editing_recipe->ID, 'recipe_cuisine', array( 'fields' => 'ids' ) ) : array();
$selected_courses = $editing_recipe ? wp_get_post_terms( $editing_recipe->ID, 'recipe_course', array( 'fields' => 'ids' ) ) : array();
$selected_difficulties = $editing_recipe ? wp_get_post_terms( $editing_recipe->ID, 'recipe_difficulty', array( 'fields' => 'ids' ) ) : array();
$ingredient_rows = $editing_recipe ? get_post_meta( $editing_recipe->ID, '_pragathoys_ingredient_rows', true ) : array();
if ( ! is_array( $ingredient_rows ) ) {
	$ingredient_rows = array();
}
$existing_steps = $editing_recipe ? get_post_meta( $editing_recipe->ID, '_pragathoys_steps', true ) : array();
if ( ! is_array( $existing_steps ) ) {
	$existing_steps = array();
}
$steps_text = implode( PHP_EOL, $existing_steps );
?>
<div class="pragathoys-recipes-dashboard">
	<h2><?php esc_html_e( 'Recipe Dashboard', 'pragathoys-recipes' ); ?></h2>

	<?php if ( ! empty( $_GET['recipe_saved'] ) ) : ?>
		<p class="pragathoys-message success"><?php esc_html_e( 'Your recipe was saved successfully.', 'pragathoys-recipes' ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $_GET['status_changed'] ) ) : ?>
		<p class="pragathoys-message success"><?php esc_html_e( 'The recipe status was updated.', 'pragathoys-recipes' ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $_GET['recipe_deleted'] ) ) : ?>
		<p class="pragathoys-message success"><?php esc_html_e( 'The recipe was deleted.', 'pragathoys-recipes' ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $_GET['ingredient_requested'] ) ) : ?>
		<p class="pragathoys-message success"><?php esc_html_e( 'Your ingredient suggestion was submitted for review.', 'pragathoys-recipes' ); ?></p>
	<?php endif; ?>

	<?php $recipe_error = isset( $_GET['recipe_error'] ) ? sanitize_text_field( wp_unslash( $_GET['recipe_error'] ) ) : ''; if ( ! empty( $recipe_error ) ) : $recipe_error_messages = array_filter( array_map( 'trim', explode( '|', $recipe_error ) ) ); ?>
		<div class="pragathoys-message error">
			<p><?php esc_html_e( 'Please correct the following issues:', 'pragathoys-recipes' ); ?></p>
			<ul class="pragathoys-error-list">
				<?php foreach ( $recipe_error_messages as $message ) : ?>
					<li><?php echo esc_html( $message ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="pragathoys-card-inline">		
		<div class="pragathoys-links-row">
			<a href="<?php echo esc_url( $list_page ); ?>"><?php esc_html_e( 'List Recipes', 'pragathoys-recipes' ); ?></a>
			<a href="<?php echo esc_url( $add_page ); ?>"><?php esc_html_e( 'Add New Recipe', 'pragathoys-recipes' ); ?></a>
			<a href="<?php echo esc_url( $suggest_page ); ?>"><?php esc_html_e( 'Suggest Ingredient', 'pragathoys-recipes' ); ?></a>
		</div>
	</div>

	<div class="pragathoys-summary">
		<div class="pragathoys-card">			
			<div><?php printf( esc_html__( 'Total recipes: %d', 'pragathoys-recipes' ), absint( $stats['total'] ) ); ?></div>
			<div><?php printf( esc_html__( 'Published: %d', 'pragathoys-recipes' ), absint( $stats['published'] ) ); ?></div>
			<div><?php printf( esc_html__( 'Drafts: %d', 'pragathoys-recipes' ), absint( $stats['draft'] ) ); ?></div>
		</div>
	</div>

	<?php if ( $show_form ) : ?>
	<div class="pragathoys-form-card" id="recipe-form-section">
		<h3><?php echo $editing_recipe ? esc_html__( 'Edit Recipe', 'pragathoys-recipes' ) : esc_html__( 'Create a New Recipe', 'pragathoys-recipes' ); ?></h3>
		<p class="pragathoys-form-hint"><?php esc_html_e( 'Required fields are marked with *', 'pragathoys-recipes' ); ?></p>
		<form method="post" class="pragathoys-recipe-form" enctype="multipart/form-data">
			<?php wp_nonce_field( 'pragathoys_recipe_form', 'pragathoys_recipe_nonce' ); ?>
			<input type="hidden" name="pragathoys_recipe_action" value="save_recipe" />
			<input type="hidden" name="recipe_id" value="<?php echo $editing_recipe ? esc_attr( $editing_recipe->ID ) : ''; ?>" />

			<div class="pragathoys-form-grid">
				<div>
					<label for="recipe_title"><?php esc_html_e( 'Title', 'pragathoys-recipes' ); ?></label>
					<input type="text" id="recipe_title" name="recipe_title" value="<?php echo $editing_recipe ? esc_attr( $editing_recipe->post_title ) : ''; ?>" required />
				</div>
				<div>
					<label for="recipe_featured_image"><?php esc_html_e( 'Featured Image', 'pragathoys-recipes' ); ?></label>
					<input type="file" id="recipe_featured_image" name="recipe_featured_image" accept="image/*" />
				</div>
			</div>

			<div class="pragathoys-form-grid">
				<div>
					<label for="recipe_category"><?php esc_html_e( 'Food Categories', 'pragathoys-recipes' ); ?></label>
					<div class="pragathoys-checkbox-list">
						<?php foreach ( $categories as $category ) : ?>
							<label><input type="checkbox" name="recipe_category[]" value="<?php echo esc_attr( $category->term_id ); ?>" <?php checked( in_array( $category->term_id, $selected_terms, true ) ); ?> /> <?php echo esc_html( $category->name ); ?></label>
						<?php endforeach; ?>
					</div>
				</div>
				<div>
					<label for="recipe_cuisine"><?php esc_html_e( 'Cuisine', 'pragathoys-recipes' ); ?></label>
					<select id="recipe_cuisine" name="recipe_cuisine[]" multiple>
						<?php foreach ( $cuisines as $cuisine ) : ?>
							<option value="<?php echo esc_attr( $cuisine->term_id ); ?>" <?php selected( in_array( $cuisine->term_id, $selected_cuisines, true ) ); ?>><?php echo esc_html( $cuisine->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="pragathoys-form-grid">
				<div>
					<label for="recipe_course"><?php esc_html_e( 'Course', 'pragathoys-recipes' ); ?></label>
					<select id="recipe_course" name="recipe_course[]" multiple>
						<?php foreach ( $courses as $course ) : ?>
							<option value="<?php echo esc_attr( $course->term_id ); ?>" <?php selected( in_array( $course->term_id, $selected_courses, true ) ); ?>><?php echo esc_html( $course->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="recipe_difficulty"><?php esc_html_e( 'Difficulty', 'pragathoys-recipes' ); ?></label>
					<select id="recipe_difficulty" name="recipe_difficulty[]">
						<option value="0"><?php esc_html_e( 'Select', 'pragathoys-recipes' ); ?></option>
						<?php foreach ( $difficulties as $difficulty ) : ?>
							<option value="<?php echo esc_attr( $difficulty->term_id ); ?>" <?php selected( in_array( $difficulty->term_id, $selected_difficulties, true ) ); ?>><?php echo esc_html( $difficulty->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="pragathoys-form-grid">
				<div>
					<label for="recipe_prep_time"><?php esc_html_e( 'Prep Time (minutes)', 'pragathoys-recipes' ); ?></label>
					<input type="number" id="recipe_prep_time" name="recipe_prep_time" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_prep_time', true ) ) : ''; ?>" />
				</div>
				<div>
					<label for="recipe_cook_time"><?php esc_html_e( 'Cook Time (minutes)', 'pragathoys-recipes' ); ?></label>
					<input type="number" id="recipe_cook_time" name="recipe_cook_time" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_cook_time', true ) ) : ''; ?>" />
				</div>
			</div>

			<div class="pragathoys-form-grid">
				<div>
					<label for="recipe_total_time"><?php esc_html_e( 'Total Time (minutes)', 'pragathoys-recipes' ); ?></label>
					<input type="number" id="recipe_total_time" name="recipe_total_time" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_total_time', true ) ) : ''; ?>" />
				</div>
				<div>
					<label for="recipe_servings"><?php esc_html_e( 'Servings', 'pragathoys-recipes' ); ?></label>
					<input type="number" id="recipe_servings" name="recipe_servings" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_servings', true ) ) : ''; ?>" />
				</div>
			</div>

			<div class="pragathoys-form-grid">
				<div>
					<label for="recipe_calories"><?php esc_html_e( 'Calories', 'pragathoys-recipes' ); ?></label>
					<input type="number" id="recipe_calories" name="recipe_calories" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_calories', true ) ) : ''; ?>" />
				</div>
				<div>
					<label for="recipe_description"><?php esc_html_e( 'Description', 'pragathoys-recipes' ); ?></label>
					<textarea id="recipe_description" name="recipe_description" rows="3"><?php echo $editing_recipe ? esc_textarea( get_post_meta( $editing_recipe->ID, '_pragathoys_description', true ) ) : ''; ?></textarea>
				</div>
			</div>

			<div class="pragathoys-card-inline">
				<h4><?php esc_html_e( 'Ingredients', 'pragathoys-recipes' ); ?> <span class="pragathoys-required">*</span></h4>
				<div id="ingredient-rows">
					<?php foreach ( $ingredient_rows as $index => $row ) : ?>
						<div class="ingredient-row">
							<input type="text" name="ingredient_amount[]" value="<?php echo esc_attr( $row['amount'] ?? '' ); ?>" placeholder="<?php echo esc_attr__( '500', 'pragathoys-recipes' ); ?>" />
							<input type="text" name="ingredient_unit[]" value="<?php echo esc_attr( $row['unit'] ?? '' ); ?>" placeholder="<?php echo esc_attr__( 'g', 'pragathoys-recipes' ); ?>" />
							<input type="text" name="ingredient_name[]" value="<?php echo esc_attr( $row['name'] ?? '' ); ?>" placeholder="<?php echo esc_attr__( 'Flour', 'pragathoys-recipes' ); ?>" class="ingredient-autocomplete" list="ingredient-options" />
							<input type="text" name="ingredient_notes[]" value="<?php echo esc_attr( $row['notes'] ?? '' ); ?>" placeholder="<?php echo esc_attr__( 'Optional notes', 'pragathoys-recipes' ); ?>" />
							<button type="button" class="secondary remove-ingredient-row"><?php esc_html_e( 'Remove', 'pragathoys-recipes' ); ?></button>
						</div>
					<?php endforeach; ?>
					<?php if ( empty( $ingredient_rows ) ) : ?>
						<div class="ingredient-row">
							<input type="text" name="ingredient_amount[]" placeholder="<?php echo esc_attr__( '500', 'pragathoys-recipes' ); ?>" />
							<input type="text" name="ingredient_unit[]" placeholder="<?php echo esc_attr__( 'g', 'pragathoys-recipes' ); ?>" />
							<input type="text" name="ingredient_name[]" placeholder="<?php echo esc_attr__( 'Flour', 'pragathoys-recipes' ); ?>" class="ingredient-autocomplete" list="ingredient-options" />
							<input type="text" name="ingredient_notes[]" placeholder="<?php echo esc_attr__( 'Optional notes', 'pragathoys-recipes' ); ?>" />
							<button type="button" class="secondary remove-ingredient-row"><?php esc_html_e( 'Remove', 'pragathoys-recipes' ); ?></button>
						</div>
					<?php endif; ?>
				</div>
				<datalist id="ingredient-options">
					<?php foreach ( $approved_ingredients as $ingredient ) : ?>
						<option value="<?php echo esc_attr( $ingredient->name ); ?>"></option>
					<?php endforeach; ?>
				</datalist>
				<button type="button" class="secondary" id="add-ingredient-row"><?php esc_html_e( 'Add Ingredient', 'pragathoys-recipes' ); ?></button>
			</div>

			<div class="pragathoys-card-inline">
				<h4><?php esc_html_e( 'Steps', 'pragathoys-recipes' ); ?> <span class="pragathoys-required">*</span></h4>
				<div id="recipe-steps-list">
					<?php if ( ! empty( $existing_steps ) ) : foreach ( $existing_steps as $index => $step ) : ?>
						<div class="step-row">
							<textarea name="recipe_steps[]" rows="3" placeholder="<?php echo esc_attr( sprintf( __( 'Step %d', 'pragathoys-recipes' ), $index + 1 ) ); ?>"><?php echo esc_textarea( $step ); ?></textarea>
							<button type="button" class="secondary remove-step-row"><?php esc_html_e( 'Remove', 'pragathoys-recipes' ); ?></button>
						</div>
					<?php endforeach; else : ?>
						<div class="step-row">
							<textarea name="recipe_steps[]" rows="3" placeholder="<?php echo esc_attr__( 'Step 1', 'pragathoys-recipes' ); ?>"></textarea>
							<button type="button" class="secondary remove-step-row"><?php esc_html_e( 'Remove', 'pragathoys-recipes' ); ?></button>
						</div>
					<?php endif; ?>
				</div>
				<button type="button" class="secondary" id="add-step-row"><?php esc_html_e( 'Add Step', 'pragathoys-recipes' ); ?></button>
			</div>

			<div class="pragathoys-card-inline">
				<h4><?php esc_html_e( 'Nutrition (Optional)', 'pragathoys-recipes' ); ?></h4>
				<div class="pragathoys-form-grid">
					<div><label for="recipe_protein"><?php esc_html_e( 'Protein', 'pragathoys-recipes' ); ?></label><input type="number" step="0.1" id="recipe_protein" name="recipe_protein" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_nutrition', true )['protein'] ?? '' ) : ''; ?>" /></div>
					<div><label for="recipe_fat"><?php esc_html_e( 'Fat', 'pragathoys-recipes' ); ?></label><input type="number" step="0.1" id="recipe_fat" name="recipe_fat" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_nutrition', true )['fat'] ?? '' ) : ''; ?>" /></div>
					<div><label for="recipe_saturated_fat"><?php esc_html_e( 'Saturated Fat', 'pragathoys-recipes' ); ?></label><input type="number" step="0.1" id="recipe_saturated_fat" name="recipe_saturated_fat" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_nutrition', true )['saturated_fat'] ?? '' ) : ''; ?>" /></div>
					<div><label for="recipe_carbohydrates"><?php esc_html_e( 'Carbohydrates', 'pragathoys-recipes' ); ?></label><input type="number" step="0.1" id="recipe_carbohydrates" name="recipe_carbohydrates" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_nutrition', true )['carbohydrates'] ?? '' ) : ''; ?>" /></div>
					<div><label for="recipe_sugar"><?php esc_html_e( 'Sugar', 'pragathoys-recipes' ); ?></label><input type="number" step="0.1" id="recipe_sugar" name="recipe_sugar" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_nutrition', true )['sugar'] ?? '' ) : ''; ?>" /></div>
					<div><label for="recipe_fiber"><?php esc_html_e( 'Fiber', 'pragathoys-recipes' ); ?></label><input type="number" step="0.1" id="recipe_fiber" name="recipe_fiber" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_nutrition', true )['fiber'] ?? '' ) : ''; ?>" /></div>
					<div><label for="recipe_sodium"><?php esc_html_e( 'Sodium', 'pragathoys-recipes' ); ?></label><input type="number" step="0.1" id="recipe_sodium" name="recipe_sodium" value="<?php echo $editing_recipe ? esc_attr( get_post_meta( $editing_recipe->ID, '_pragathoys_nutrition', true )['sodium'] ?? '' ) : ''; ?>" /></div>
				</div>
			</div>

			<p>
				<button type="submit"><?php echo $editing_recipe ? esc_html__( 'Update Recipe', 'pragathoys-recipes' ) : esc_html__( 'Create Recipe', 'pragathoys-recipes' ); ?></button>
			</p>
		</form>
	</div>

	<?php endif; ?>

	<?php if ( $show_suggest ) : ?>
	<div class="pragathoys-card-inline" id="ingredient-suggestion-section">
		<h3><?php esc_html_e( 'Suggest a New Ingredient', 'pragathoys-recipes' ); ?></h3>
		<form method="post" class="pragathoys-inline-request">
			<?php wp_nonce_field( 'pragathoys_recipe_form', 'pragathoys_recipe_nonce' ); ?>
			<input type="hidden" name="pragathoys_recipe_action" value="suggest_ingredient" />
			<input type="text" name="ingredient_request_name" placeholder="<?php echo esc_attr__( 'e.g. Saffron', 'pragathoys-recipes' ); ?>" />
			<button type="submit"><?php esc_html_e( 'Request Ingredient', 'pragathoys-recipes' ); ?></button>
		</form>
	</div>
	<?php endif; ?>

	<?php if ( $show_list ) : ?>
	<div class="pragathoys-list-card" id="recipe-list-section">
		<h3><?php current_user_can( 'manage_options' ) ? esc_html_e( 'All Recipes', 'pragathoys-recipes' ) : esc_html_e( 'Your Recipes', 'pragathoys-recipes' ); ?></h3>
		<?php if ( $recipes ) : ?>
			<table class="pragathoys-recipe-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Recipe', 'pragathoys-recipes' ); ?></th>
						<th><?php esc_html_e( 'Status', 'pragathoys-recipes' ); ?></th>
						<th><?php esc_html_e( 'Actions', 'pragathoys-recipes' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $recipes as $recipe ) : ?>
						<tr>
							<td>
								<strong><?php echo esc_html( $recipe->post_title ); ?></strong>
								<div class="pragathoys-meta"><?php echo esc_html( current_user_can( 'manage_options' ) ? get_the_author_meta( 'display_name', $recipe->post_author ) : '' ); ?></div>
							</td>
							<td><?php echo esc_html( 'publish' === $recipe->post_status ? __( 'Published', 'pragathoys-recipes' ) : __( 'Draft', 'pragathoys-recipes' ) ); ?></td>
							<td>
								<div class="pragathoys-actions">
									<a href="<?php echo esc_url( get_permalink( $recipe->ID ) ); ?>" target="_blank"><?php esc_html_e( 'View', 'pragathoys-recipes' ); ?></a>
									<a href="<?php echo esc_url( add_query_arg( array( 'edit_recipe' => $recipe->ID, 'pragathoys_view' => 'add' ), home_url( add_query_arg( array(), wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ); ?>"><?php esc_html_e( 'Edit', 'pragathoys-recipes' ); ?></a>
									<form method="post" class="inline-form">
										<?php wp_nonce_field( 'pragathoys_recipe_form', 'pragathoys_recipe_nonce' ); ?>
										<input type="hidden" name="pragathoys_recipe_action" value="toggle_publish" />
										<input type="hidden" name="recipe_id" value="<?php echo esc_attr( $recipe->ID ); ?>" />
										<button type="submit"><?php echo 'publish' === $recipe->post_status ? esc_html__( 'Unpublish', 'pragathoys-recipes' ) : esc_html__( 'Publish', 'pragathoys-recipes' ); ?></button>
									</form>
									<form method="post" class="inline-form">
										<?php wp_nonce_field( 'pragathoys_recipe_form', 'pragathoys_recipe_nonce' ); ?>
										<input type="hidden" name="pragathoys_recipe_action" value="delete_recipe" />
										<input type="hidden" name="recipe_id" value="<?php echo esc_attr( $recipe->ID ); ?>" />
										<button type="submit" class="danger"><?php esc_html_e( 'Delete', 'pragathoys-recipes' ); ?></button>
									</form>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p><?php esc_html_e( 'No recipes to display yet.', 'pragathoys-recipes' ); ?></p>
		<?php endif; ?>
	</div>
	<?php endif; ?>
</div>
