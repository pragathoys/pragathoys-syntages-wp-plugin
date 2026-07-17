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
				<label for="pragathoys_cooking_time"><?php esc_html_e( 'Max Cooking Time', 'pragathoys-recipes' ); ?></label>
				<input type="number" id="pragathoys_cooking_time" name="pragathoys_cooking_time" value="<?php echo esc_attr( $filters['cooking_time'] ); ?>" />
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
