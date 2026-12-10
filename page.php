<?php

//Include
include_once __DIR__ . '/includes/functions.php';

$action  = filter_input(INPUT_POST, 'action') ?? '';
$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

if ($action === 'ConfirmDelete' && $eventId !== null && $eventId !== false)
{
    $events = JSONdecode();

    foreach ($events as $index => $event)
    {
        if ($event['id'] == $eventId)
        {
            // Optional: Also delete the uploaded image file from uploads/ if it exists
            if (!empty($event['image']))
            {
                $imageFile = __DIR__ . '/' . $event['image'];
                if (file_exists($imageFile))
                {
                    unlink($imageFile);
                }
            }

            unset($events[$index]);
            break;
        }
    }
    JSONencodeAndUpdate($events);
}

// Handle Saving Edits
if ($action === 'SaveEdit' && $eventId !== null && $eventId !== false)
{
    $events = JSONdecode();
    $errors = '';
    $image = '';

    $updatedName = trim($_POST['event_name'] ?? '');
    $updatedDate = trim($_POST['date'] ?? '');
    $updatedLocation = trim($_POST['location'] ?? '');
    $updatedCategory = $_POST['category'] ?? '';
    $updatedDescription = trim($_POST['description'] ?? '');

    if ($updatedName === '' || $updatedDate === '' || $updatedLocation === '' || $updatedCategory === '' || $updatedDescription === '') {
        $errors .= 'All text fields are required when editing.<br>';
    }

    // Check if the user selected a replacement image
    $hasNewImage = (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] !== UPLOAD_ERR_NO_FILE);
    if ($hasNewImage) {
        // Reuse your existing upload.php (sets $image or appends to $errors)
        require __DIR__ . '/includes/upload.php';
    }

    if ($errors === '') {
        foreach ($events as $index => $event) {
            if ($event['id'] == $eventId) {
                $events[$index]['name'] = $updatedName;
                $events[$index]['date'] = $updatedDate;
                $events[$index]['location'] = $updatedLocation;
                $events[$index]['category'] = $updatedCategory;
                $events[$index]['description'] = $updatedDescription;
                break;
            }
        }
        JSONencodeAndUpdate($events);
    } else
    {
        // Keep the card in Edit mode if validation failed
        $action = 'Edit';
    }
}


?>


<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>"Tech Event List"</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>

    <body>
        <!-- Header -->
        <?php include_once(__DIR__.'/includes/header.php') ?>

        <!-- Main-->
        <main>
            <?php
                switch ($action)
                {
                    case 'Details':
                        include_once(__DIR__ . '/details.php');
                        break;

                    case 'About':
                        include_once(__DIR__ . '/about.php');
                        break;

                    default:
                        ?>
                        <form action="" method="post">
                            <button type="submit" name="action" value="About">About</button>
                        </form>
                        <?php


                        // Show Add form on the main page
                        include_once(__DIR__ . '/add.php');

                        // Decode JASON
                        $events = JSONdecode();

                        include_once(__DIR__ . '/includes/filter.php');

                       ?><h2>Events</h2><?php
                        // Draw cards (passing $action and $eventId so inline Edit/Delete knows which card is active)
                        drawCards($events, $action, $eventId, $selectedCategory);
                        break;
                }
            ?>
        </main>
    </body>


    <!-- Footer -->
    <?php include_once(__DIR__.'/includes/footer.php') ?>

</html>