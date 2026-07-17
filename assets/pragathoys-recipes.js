document.addEventListener('DOMContentLoaded', function () {
	var ingredientContainer = document.getElementById('ingredient-rows');
	var addIngredientButton = document.getElementById('add-ingredient-row');
	var stepContainer = document.getElementById('recipe-steps-list');
	var addStepButton = document.getElementById('add-step-row');

	if (addIngredientButton && ingredientContainer) {
		addIngredientButton.addEventListener('click', function () {
			var row = document.createElement('div');
			row.className = 'ingredient-row';
			row.innerHTML = [
				'<input type="text" name="ingredient_amount[]" placeholder="500" />',
				'<input type="text" name="ingredient_unit[]" placeholder="g" />',
				'<input type="text" name="ingredient_name[]" placeholder="Flour" class="ingredient-autocomplete" list="ingredient-options" />',
				'<input type="text" name="ingredient_notes[]" placeholder="Optional notes" />',
				'<button type="button" class="secondary remove-ingredient-row">Remove</button>'
			].join('');
			ingredientContainer.appendChild(row);
		});
	}

	if (addStepButton && stepContainer) {
		addStepButton.addEventListener('click', function () {
			var row = document.createElement('div');
			row.className = 'step-row';
			row.innerHTML = [
				'<textarea name="recipe_steps[]" rows="3" placeholder="Add a new step"></textarea>',
				'<button type="button" class="secondary remove-step-row">Remove</button>'
			].join('');
			stepContainer.appendChild(row);
		});
	}

	document.addEventListener('click', function (event) {
		if (event.target.classList.contains('remove-ingredient-row')) {
			var row = event.target.closest('.ingredient-row');
			if (row) {
				row.remove();
			}
		}

		if (event.target.classList.contains('remove-step-row')) {
			var stepRow = event.target.closest('.step-row');
			if (stepRow) {
				stepRow.remove();
			}
		}
	});
});
