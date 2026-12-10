<?php

//The bulk of this was adapted from Google AI

//Check if the file isn't empty and that there aren't any errors inside the file array
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] !== UPLOAD_ERR_NO_FILE)
{
    //Setup
    //Get the array with info about the image
    $file = $_FILES['image_upload'];

    //Directory
    $uploadDir = dirname(__DIR__) . '/uploads/';

    //MAx size (this should be  2mb)
    $maxSize = 2 * 1024 * 1024;

    //Check for issues
    //This allegedly returns an error if the upload is interrupted but I've not seen it trigger yet,
    if ($file['error'] !== UPLOAD_ERR_OK)
    {
        //Error, file is bigger than the limit
        if ($file['error'] =="1")
        {
            $errors .= '<br>File is too large. Maximum size is 2MB.';
        }
        //Other errors
        else
        {
            $errors .= '<br>Upload failed with error code: ' . $file['error'];
        }
    }

    //Otherwise run everything if there are no issues
    else
    {
        $imageInfo = getimagesize($file['tmp_name']);
        $mimeType  = $imageInfo['mime'] ?? '';

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        if ($imageInfo === false || !array_key_exists($mimeType, $allowedTypes))
        {
            $errors .= '<br>Invalid file type. Only JPG, PNG, GIF, and WEBP images are allowed.';
        }
        elseif ($errors === '')
        {
            if (!is_dir($uploadDir))
            {
                mkdir($uploadDir, 0755, true);
            }

            //Sanitize the original name
            $extension    = $allowedTypes[$mimeType];
            $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
            $safeBaseName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $originalName);
            $safeBaseName = trim($safeBaseName, '_');

            //fallback if someone enters empty, or close to empty, name
            if ($safeBaseName === '')
            {
                $safeBaseName = 'image';
            }

            //Piece the file together with extension and directory
            $newFileName = $safeBaseName . '.' . $extension;
            $destination = $uploadDir . $newFileName;

            //Check if there's already a file with that name in the destination
            if (file_exists($destination))
            {
                //Output an error if there is
                {
                    $errors .= '<br>This file already exists';
                }
            }
            else
            {
                //Move to /uploads or output an error if you can't
                if (move_uploaded_file($file['tmp_name'], $destination))
                {
                    $image = 'uploads/' . $newFileName;
                }
                else
                {
                    $errors .= '<br>Error moving the uploaded file. Check folder permissions.';
                }
            }
        }
    }
}
else
{
    $errors .= '<br>Image is required';
}