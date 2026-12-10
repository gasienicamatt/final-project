<div class="delete-prompt">

    <!-- Display prompt and sanitize the event name (probably redundant) -->
    <p><strong>Would you like to delete "<?= htmlspecialchars($event['name']) ?>"?</strong></p>

    <!-- Yes Button -->
    <form action="" method="post">
        <input type="hidden" name="event_id" value="<?= htmlspecialchars($event['id']) ?>">
        <button type="submit" name="action" value="ConfirmDelete">Yes</button>
    </form>

    <!-- No button -->
    <form action="#event-<?= htmlspecialchars($event['id']) ?>" method="post">
        <button type="submit" name="action" value="">No</button>
    </form>
</div>