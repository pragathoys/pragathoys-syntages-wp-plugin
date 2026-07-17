document.addEventListener('DOMContentLoaded', function () {
	var addButton = document.getElementById('add-ingredient-row');
	var container = document.getElementById('ingredient-rows');

	if (!addButton || !container) {
		return;
	}

	addButton.addEventListener('click', function () {
		var row = document.createElement('div');
		row.className = 'ingredient-row';
		row.innerHTML = [
			'<input type="text" name="ingredient_amount[]" placeholder="500" />',
			'<input type="text" name="ingredient_unit[]" placeholder="g" />',
			'<input type="text" name="ingredient_name[]" placeholder="Flour" />',
			'<input type="text" name="ingredient_notes[]" placeholder="Optional notes" />'
		].join('');
		container.appendChild(row);
	});
});
