<?php

    require_once __DIR__ . '/includes/functions.php';

    //Get JSON
    $events = JSONdecode();

    //Set date to today for date picker
    date_default_timezone_set('America/Chicago');
    $today = date('Y-m-d');

    //Initialise all variables
    $eventName = '';
    $date  = $today;
    $location     = '';
    $description   = '';

    //Get image
    $image = "";

    //Associative array for the categories so you can have a drop down menu for the user
    //works in tandem with $selectedCategory to pick an option
    $categories = [
            'Misc'  => 'Miscellaneous',
            'Technology'  => 'Technology',
            'Music' => 'Music',
            'Playtesting'  => 'Playtesting',
            'Hackathon'  => 'Hackathon'
    ];
    $selectedCategory = '';

    //Keep track of errors
    $errors    = '';

    //Tick this to true when everything goes well and is checked
    $success   = false;

    //MAke sure this isn't empty and the request is successful
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event']))
    {
        $eventName = trim($_POST['event_name'] ?? '');
        $location  = trim($_POST['location'] ?? '');
        $selectedCategory = $_POST['category'] ?? '';
        $description = trim($_POST['description'] ?? '');
        //$fullImage   = $_FILES['image_upload'];
        //$image = $fullImage['name'];
        $date = trim($_POST['date'] ?? '');

        if ($eventName === '')
        {
            $errors .= 'Event name is required';
        }
        if ($date === '') {
            $errors .= '<br>Date is required';
        }
        if ($location === '')
        {
            $errors .= "<br>Location is required";
        }
        if ($selectedCategory === '')
        {
            $errors .= "<br>Category is required";
        }
        if ($description === '')
        {
            $errors .= "<br>Description is required";
        }

        require __DIR__ . '/includes/upload.php';

        //Generate unique ID
        if ($errors ==='')
        {
            $success = true;
            $goodID = false;

            while($goodID === false)
            {
                //Gets UNIX time as a 'random' number since it's basically impossible to get the same time twice
                $id = time();
                $goodID = true;

                //Loop to make sure there isn't another id mathich this one
                foreach ($events as $event)
                {
                    if ($event['id'] === $id)
                    {
                        ///If you find a match repeat
                        $goodID = false;
                    }
                }
            }

            //Put everything together and add to the last position of the json array
            $events[] = [
                    'id' => $id,
                    'name' => $eventName,
                    'date' => $date,
                'location' => $location,
                'category' => $selectedCategory,
                'description' => $description,
                'image' => $image,
            ];

            //Override
            JSONencodeAndUpdate($events);
        }
    }
?>

<h2>Add a new event</h2>
<div class="add-group">
    <form method="POST" action="" enctype="multipart/form-data">

        <div class="form-group">
            <label for="event_name">Event Name*</label>
            <input type="text" id="event_name" name="event_name" value="<?= htmlspecialchars($eventName) ?>" required>
            <label for="date">Date *</label>
            <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
        </div>

        <div class="form-group">
            <!-- Location -->
            <label for="location">Location*</label>
            <input type="text" id="location" name="location" value="<?= htmlspecialchars($location) ?>" required>

            <!-- Drop down menu for categories -->
            <label for="category">Category*</label>
            <select name="category" id="category" required>
                <option value="">-- Select a Category --</option>
                <?php foreach ($categories as $id => $name): ?>
                    <option value="<?= htmlspecialchars($id) ?>" <?= ($selectedCategory === $id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
                <label for="image_upload">Choose an image*:</label>
                <input type="file" name="image_upload" id="image_upload" accept=".jpg, .jpeg, .png, .gif, .webp" required>
        </div>

        <div class="form-group">
            <label for="description">Description*</label>
            <textarea id="description" name="description" required><?= htmlspecialchars($description) ?></textarea>
        </div>

        <input type="submit" name="add_event" value="Submit Form">
    </form>
</div>
<?php if (!empty($errors)): ?>
    <div class = "errors_class"
        <?php echo $errors; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="success">
        <strong>Form submitted successfully!</strong><br>
    </div>
<?php endif; ?>