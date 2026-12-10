<?php

// Get the current category, hopefully a GET function is fine
$selectedCategory = $_GET['category'] ?? '';

// Get categories based on the ones already on cards (don't use the default array for categories so the cards can't just display nothing anymore)
$categories = array_unique(array_column($events, 'category'));

//sort
sort($categories);
?>

<!-- Display the filter, use selected category for hiding unwanted cards -->
<form method="get" action="" class="filter-form">

    <label for="category-filter">Filter by Category:</label>

    <select name="category" id="category-filter" onchange="this.form.submit()">

        <option value="">All Categories</option>

        <!-- Small categories are lil cats (^.^)-->
        <?php foreach ($categories as $cat): ?>

            <option value="<?php echo htmlspecialchars($cat); ?>"
                <?php if ($selectedCategory === $cat) echo 'selected'; ?>>
                <?php echo htmlspecialchars($cat); ?>
            </option>

        <?php endforeach; ?>

    </select>

</form>