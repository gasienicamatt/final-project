<?php

function JSONdecode()
{
    //Read JSON File
    $path = dirname(__DIR__) . '/data/events.json';

    //Get the thingy
    $json = file_get_contents($path);

    //Convert into an array
    return json_decode($json, true);
}
function JSONencodeAndUpdate($json): void
{
    //Encode and override the json file
    $json =  json_encode($json, JSON_PRETTY_PRINT);
    file_put_contents(dirname(__DIR__) . '/data/events.json', $json, LOCK_EX);
}

//Draws cards with content
function drawCards($events, $activeAction = '', $activeId = null, $selectedCategory = ''): void
{
    //Hiding and displaying the delete prompt and edit replacing the actual content was adapted from Google AI
    ?>
    <div class="container">
        <?php foreach ($events as $event): ?>

            <?php if ($selectedCategory === '' || $event['category'] === $selectedCategory): ?>

                <?php
                $edit  = ($activeAction === 'Edit' && $activeId == $event['id']);
                $delete = ($activeAction === 'Delete' && $activeId == $event['id']);

                $cardAnchor = 'event-' . htmlspecialchars($event['id']);
                ?>

                <div class="card" id="<?= $cardAnchor ?>">

                    <!-- If the edit button is pressed only display the editable version of this card -->
                    <?php if ($edit): ?>
                        <?php include dirname(__DIR__) . '/edit.php'; ?>
                    <?php else: ?>

                        <!--Card heading-->
                        <h2><?php echo $event['name']; ?></h2>

                        <!-- Card image-->
                        <img src="<?php echo $event['image'] ?>" alt="Avatar" style="width:100%">

                        <!-- Card info  -->
                        <div class="container">
                            <?php echo "<br>Date<br>".$event['date']; ?>
                            <?php echo "<br><br>Location<br>".$event['location']; ?>
                            <?php echo "<br><br>Description<br>".substr($event['description'],0,70)."..."; ?>
                            <?php echo "<br><br>Category: ".$event['category']; ?>
                        </div>

                        <!-- Interactive buttons -->
                        <div class="card_buttons">
                            <form action="" method="post">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <button type="submit" name="action" value="Details">View Details</button>
                            </form>

                            <!--Anchor for edit so the camera stays on it after clicking-->
                            <form action="#<?= $cardAnchor ?>" method="post">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <input type="submit" name="action" value="Edit">
                            </form>

                            <!--Anchor for Delete button so the camera goes back to this position after clicking -->
                            <form action="#<?= $cardAnchor ?>" method="post">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <input type="submit" name="action" value="Delete">
                            </form>
                        </div>
                    <?php endif; ?>

                    <!-- Show delete prompt-->
                    <?php if ($delete): ?>
                        <?php include dirname(__DIR__) . '/delete.php'; ?>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

        <?php endforeach; ?>
    </div>
    <?php
}
?>