<?php

$categories = [
    'Misc'  => 'Miscellaneous',
    'Technology'  => 'Technology',
    'Music' => 'Music',
    'Playtesting'  => 'Playtesting',
    'Hackathon'  => 'Hackathon'
];

$cardAnchor = 'event-' . htmlspecialchars($event['id']);

?>

<form action="#<?= $cardAnchor ?>" method="post" enctype="multipart/form-data" class="edit-card-form">
    <input type="hidden" name="event_id" value="<?= htmlspecialchars($event['id']) ?>">

    <!-- Event Name -->
    <div class="form-group">
        <label for="edit_name_<?= htmlspecialchars($event['id']) ?>">Event Name*</label>
        <input type="text" id="edit_name_<?= htmlspecialchars($event['id']) ?>" name="event_name" value="<?= htmlspecialchars($event['name']) ?>" required>
    </div>

    <!-- Image - Maybe find a way to let user replace it if there's time but idk rn i wanna sleep :<-->
    <img src="<?= $event['image'] ?>" alt="Current Image" width = 100%>

    <!-- Date -->
    <div class="form-group">
        <label for="edit_date_<?= htmlspecialchars($event['id']) ?>">Date*</label>
        <input type="date" id="edit_date_<?= htmlspecialchars($event['id']) ?>" name="date" value="<?= htmlspecialchars($event['date']) ?>" required>
    </div>

    <!-- Location -->
    <div class="form-group">
        <label for="edit_location_<?= htmlspecialchars($event['id']) ?>">Location*</label>
        <input type="text" id="edit_location_<?= htmlspecialchars($event['id']) ?>" name="location" value="<?= htmlspecialchars($event['location']) ?>" required>
    </div>

    <!-- Description -->
    <div class="form-group">
        <label for="edit_desc_<?= htmlspecialchars($event['id']) ?>">Description*</label>
        <textarea id="edit_desc_<?= htmlspecialchars($event['id']) ?>" name="description" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>
    </div>

    <!-- Category Dropdown -->
    <div class="form-group">
        <label for="edit_category_<?= htmlspecialchars($event['id']) ?>">Category*</label>
        <select name="category" id="edit_category_<?= htmlspecialchars($event['id']) ?>" required>
            <?php foreach ($categories as $catId => $catName): ?>
                <option value="<?= htmlspecialchars($catId) ?>" <?= ($event['category'] === $catId) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($catName) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Save & Cancel Buttons -->
    <div class="card_buttons">
        <button type="submit" name="action" value="SaveEdit">Save</button>
        <button type="submit" name="action" value="" formnovalidate>Cancel</button>
    </div>
</form>