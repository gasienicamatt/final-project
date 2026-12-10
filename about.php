<?php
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

    <!-- Put all writing here -->
    <h2>Protocol Questions</h2>

    <p>1. When accessing your site HTTP handles requests and responses (like GET and POST requests). HTTPS is similar but more secure because it uses encryption.
    </p>
    <p>2. IP address is the address for the website or a device. When requesting a page it is commonly used to look up the domain name and to send information to the website and back to the device. There are 2 types currently available, IPv4 which has a smaller number of possible IP addresses, and the new IPv6 version which adds so many more usable addresses we'll most likely never run out of them.
    </p>
    <p>3. FTP is used to send files across the web as a plain text, which isn't very secure. sFTP encrypts the data and the file commands before sending them over.
    </p>
    <p>4. Based on my packet tracer knowledge there are quite a few requests and responses that happen when the user requests a page. The computer will attach a default gateway to the request so the request gets out of the network. Once it finds a way to the internet it is then routed via various networks until the target is reached. Initial request returns a response when the target is reached, to confirm the target is reachable. When both devices confirm their respective target is reachable, the file is send over in chunks before being put together in the users computer. This usually takes a fraction of a second.
    </p>

    <h2>PHP as a Business Solution</h2>
    <p>PHP would be very useful for any smaller business that wants to run a relatively basic website without the need for JavaScript. It can be used to access databases which could be costly but a company can rent some space on a server run by a 3rd party, saving a lot of space and resources. PHP can give their website some interactive elements and the ability to customize the experience based on user’s experience so I think a shopping site would greatly benefit from its usage.
    </p>
    <p>On the other hand, I would not use PHP for a very interactive website. Something that’s meant to showcase simulations or very dynamic and interactive 2D and 3D graphics would be better suited for JavaScript. For example, I don’t think Google Maps would be able to run with only the use of PHP, but it could still be used for various elements of the website other than the main interactive content. It just wouldn’t work well on its own. There may also be cases where server access is costly, like for hobbyists or people living in poor countries, making any server-side language undesirable.
    </p>

</body>

<!-- Footer -->
<?php include_once('includes/footer.php') ?>

</html>