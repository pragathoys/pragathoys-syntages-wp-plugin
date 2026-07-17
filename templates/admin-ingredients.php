<div class="pragathoys-recipes-dashboard">
	<h2><?php esc_html_e( 'Ingredient Management', 'pragathoys-recipes' ); ?></h2>

	<div class="pragathoys-card-inline">
		<h3><?php esc_html_e( 'Add New Ingredient', 'pragathoys-recipes' ); ?></h3>
		<form method="post">
			<?php wp_nonce_field( 'pragathoys_ingredient_admin', 'pragathoys_ingredient_admin_nonce' ); ?>
			<input type="hidden" name="pragathoys_ingredient_action" value="add_ingredient" />
			<input type="text" name="ingredient_name" placeholder="<?php echo esc_attr__( 'e.g. Saffron', 'pragathoys-recipes' ); ?>" />
			<button type="submit"><?php esc_html_e( 'Add Ingredient', 'pragathoys-recipes' ); ?></button>
		</form>
	</div>

	<div class="pragathoys-card-inline">
		<h3><?php esc_html_e( 'Approved Ingredients', 'pragathoys-recipes' ); ?></h3>
		<?php if ( $ingredients ) : ?>
			<ul>
				<?php foreach ( $ingredients as $ingredient ) : ?>
					<li>
						<?php echo esc_html( $ingredient->name ); ?>
						<form method="post" class="inline-form">
							<?php wp_nonce_field( 'pragathoys_ingredient_admin', 'pragathoys_ingredient_admin_nonce' ); ?>
							<input type="hidden" name="pragathoys_ingredient_action" value="delete_ingredient_term" />
							<input type="hidden" name="term_id" value="<?php echo esc_attr( $ingredient->term_id ); ?>" />
							<button type="submit" class="danger"><?php esc_html_e( 'Delete', 'pragathoys-recipes' ); ?></button>
						</form>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p><?php esc_html_e( 'No approved ingredients yet.', 'pragathoys-recipes' ); ?></p>
		<?php endif; ?>
	</div>

	<div class="pragathoys-card-inline">
		<h3><?php esc_html_e( 'Pending Ingredient Requests', 'pragathoys-recipes' ); ?></h3>
		<?php if ( $requests ) : ?>
			<ul>
				<?php foreach ( $requests as $request_id => $request ) : ?>
					<li>
						<?php echo esc_html( $request['name'] ); ?>
						<form method="post" class="inline-form">
							<?php wp_nonce_field( 'pragathoys_ingredient_admin', 'pragathoys_ingredient_admin_nonce' ); ?>
							<input type="hidden" name="pragathoys_ingredient_action" value="approve_request" />
							<input type="hidden" name="request_id" value="<?php echo esc_attr( $request_id ); ?>" />
							<button type="submit"><?php esc_html_e( 'Approve', 'pragathoys-recipes' ); ?></button>
						</form>
						<form method="post" class="inline-form">
							<?php wp_nonce_field( 'pragathoys_ingredient_admin', 'pragathoys_ingredient_admin_nonce' ); ?>
							<input type="hidden" name="pragathoys_ingredient_action" value="disapprove_request" />
							<input type="hidden" name="request_id" value="<?php echo esc_attr( $request_id ); ?>" />
							<button type="submit" class="secondary"><?php esc_html_e( 'Disapprove', 'pragathoys-recipes' ); ?></button>
						</form>
						<form method="post" class="inline-form">
							<?php wp_nonce_field( 'pragathoys_ingredient_admin', 'pragathoys_ingredient_admin_nonce' ); ?>
							<input type="hidden" name="pragathoys_ingredient_action" value="delete_request" />
							<input type="hidden" name="request_id" value="<?php echo esc_attr( $request_id ); ?>" />
							<button type="submit" class="danger"><?php esc_html_e( 'Delete', 'pragathoys-recipes' ); ?></button>
						</form>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p><?php esc_html_e( 'No pending requests.', 'pragathoys-recipes' ); ?></p>
		<?php endif; ?>
	</div>
</div>
