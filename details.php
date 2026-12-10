<?php
    include_once('includes/functions.php');

    //Read JSON File
    $json = file_get_contents('data/events.json', true);

    //Convert into an array
    $events = json_decode($json, true);

    $error = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['event_id'])) {
        foreach ($events as $key => $event) {
            if ($event['id'] == $_POST['event_id']) {
                $eventID = $key;
                break;
            }
        }

        if (!isset($eventID)) {
            $error .= " Event not found.";
        }
    } else {
        $error .= " Event ID is empty.";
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
        <!-- Go back to the index page -->
        <form action="index.php" method="post">
            <input type="submit" name="back_btn" value="Go Back">
        </form>

        <!-- If there are no errors display all the data from the json table -->
        <?php  if ($error == ""): ?>
            <!-- Card image-->
            <img src="<?php echo htmlspecialchars($events[$eventID]['image']); ?>" alt="Avatar" style="width:60%">

            <h2><?php echo $events[$eventID]['name']; ?></h2>

                <?php echo "<br>Date<br>".$events[$eventID]['date']; ?>
                <?php echo "<br><br>Location<br>".$events[$eventID]['location']; ?>
                <?php echo "<br><br>".$events[$eventID]['description'] ?>
                <?php echo "<br><br>Category: ".$events[$eventID]['category']; ?>

        <!-- Error message in case of missing ID -->
        <?php else:?>
            <p> <?php echo $error ?></p>
        <?php endif ?>

    </body>

    <!-- Footer -->
    <?php include_once('includes/footer.php') ?>

</html>