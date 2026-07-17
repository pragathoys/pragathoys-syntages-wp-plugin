<div class="pragathoys-search">
	<h2><?php esc_html_e( 'Search Recipes', 'pragathoys-recipes' ); ?></h2>
	<form method="get" class="pragathoys-search-form">
		<div class="pragathoys-search-grid">
			<div>
				<label for="pragathoys_keyword"><?php esc_html_e( 'Keyword', 'pragathoys-recipes' ); ?></label>
				<input type="text" id="pragathoys_keyword" name="pragathoys_keyword" value="<?php echo esc_attr( $filters['keyword'] ); ?>" />
			</div>
			<div>
				<label for="pragathoys_food_category"><?php esc_html_e( 'Food Category', 'pragathoys-recipes' ); ?></label>
				<select id="pragathoys_food_category" name="pragathoys_food_category">
					<option value="0"><?php esc_html_e( 'Any', 'pragathoys-recipes' ); ?></option>
					<?php foreach ( $categories as $category ) : ?>
						<option value="<?php echo esc_attr( $category->term_id ); ?>" <?php selected( $filters['food_category'], $category->term_id ); ?>><?php echo esc_html( $category->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="pragathoys_cuisine"><?php esc_html_e( 'Cuisine', 'pragathoys-recipes' ); ?></label>
				<select id="pragathoys_cuisine" name="pragathoys_cuisine[]" multiple>
					<?php foreach ( $cuisines as $cuisine ) : ?>
						<option value="<?php echo esc_attr( $cuisine->term_id ); ?>" <?php selected( in_array( $cuisine->term_id, $filters['cuisine'], true ) ); ?>><?php echo esc_html( $cuisine->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="pragathoys_course"><?php esc_html_e( 'Course', 'pragathoys-recipes' ); ?></label>
				<select id="pragathoys_course" name="pragathoys_course[]" multiple>
					<?php foreach ( $courses as $course ) : ?>
						<option value="<?php echo esc_attr( $course->term_id ); ?>" <?php selected( in_array( $course->term_id, $filters['course'], true ) ); ?>><?php echo esc_html( $course->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="pragathoys_difficulty"><?php esc_html_e( 'Difficulty', 'pragathoys-recipes' ); ?></label>
				<select id="pragathoys_difficulty" name="pragathoys_difficulty">
					<option value="0"><?php esc_html_e( 'Any', 'pragathoys-recipes' ); ?></option>
					<?php foreach ( $difficulties as $difficulty ) : ?>
						<option value="<?php echo esc_attr( $difficulty->term_id ); ?>" <?php selected( $filters['difficulty'], $difficulty->term_id ); ?>><?php echo esc_html( $difficulty->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="pragathoys_prep_time"><?php esc_html_e( 'Max Prep Time', 'pragathoys-recipes' ); ?></label>
				<input type="number" id="pragathoys_prep_time" name="pragathoys_prep_time" value="<?php echo esc_attr( $filters['prep_time'] ); ?>" />
			</div>
			<div>
				<label for="pragathoys_cooking_time"><?php esc_html_e( 'Max Cook Time', 'pragathoys-recipes' ); ?></label>
				<input type="number" id="pragathoys_cooking_time" name="pragathoys_cooking_time" value="<?php echo esc_attr( $filters['cooking_time'] ); ?>" />
			</div>
			<div>
				<label for="pragathoys_total_time"><?php esc_html_e( 'Max Total Time', 'pragathoys-recipes' ); ?></label>
				<input type="number" id="pragathoys_total_time" name="pragathoys_total_time" value="<?php echo esc_attr( $filters['total_time'] ); ?>" />
			</div>
			<div>
				<label for="pragathoys_servings"><?php esc_html_e( 'Servings', 'pragathoys-recipes' ); ?></label>
				<input type="number" id="pragathoys_servings" name="pragathoys_servings" value="<?php echo esc_attr( $filters['servings'] ); ?>" />
			</div>
			<div>
				<label for="pragathoys_calories"><?php esc_html_e( 'Calories', 'pragathoys-recipes' ); ?></label>
				<input type="number" id="pragathoys_calories" name="pragathoys_calories" value="<?php echo esc_attr( $filters['calories'] ); ?>" />
			</div>
			<div>
				<label for="pragathoys_ingredient_filter"><?php esc_html_e( 'Ingredients', 'pragathoys-recipes' ); ?></label>
				<input type="text" id="pragathoys_ingredient_filter" name="pragathoys_ingredient_filter" value="<?php echo esc_attr( $filters['ingredient_filter'] ); ?>" />
			</div>
			<div>
				<label for="pragathoys_user"><?php esc_html_e( 'Author', 'pragathoys-recipes' ); ?></label>
				<select id="pragathoys_user" name="pragathoys_user">
					<option value="0"><?php esc_html_e( 'Any User', 'pragathoys-recipes' ); ?></option>
					<?php foreach ( $users as $user ) : ?>
						<option value="<?php echo esc_attr( $user->ID ); ?>" <?php selected( $filters['user'], $user->ID ); ?>><?php echo esc_html( $user->display_name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label for="pragathoys_estimated_cost"><?php esc_html_e( 'Max Estimated Cost', 'pragathoys-recipes' ); ?></label>
				<input type="number" step="0.01" id="pragathoys_estimated_cost" name="pragathoys_estimated_cost" value="<?php echo esc_attr( $filters['estimated_cost'] ); ?>" />
			</div>
		</div>
		<p><button type="submit"><?php esc_html_e( 'Search', 'pragathoys-recipes' ); ?></button></p>
	</form>

	<div class="pragathoys-search-results">
		<?php if ( $results ) : ?>
			<table class="pragathoys-search-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Recipe', 'pragathoys-recipes' ); ?></th>
						<th><?php esc_html_e( 'Author', 'pragathoys-recipes' ); ?></th>
						<th><?php esc_html_e( 'Summary', 'pragathoys-recipes' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $results as $recipe ) : ?>
						<tr>
							<td><a href="<?php echo esc_url( get_permalink( $recipe->ID ) ); ?>"><?php echo esc_html( $recipe->post_title ); ?></a></td>
							<td><?php echo esc_html( get_the_author_meta( 'display_name', $recipe->post_author ) ); ?></td>
							<td><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $recipe->post_content ), 24 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p><?php esc_html_e( 'No recipes matched your filters.', 'pragathoys-recipes' ); ?></p>
		<?php endif; ?>
	</div>
</div>
