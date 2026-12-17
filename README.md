# PHP Contact Form

A simple contact form built with plain PHP, HTML and CSS, with no frameworks or external libraries. It has three files: index.php shows the form, process.php validates the submission and sends the email, and style.css handles the look.

To set it up, open process.php and change the four constants at the top. RECIPIENT is the inbox that receives messages, SITE_NAME is used in the email subject and sender name, FROM_EMAIL is the address the email is sent from, and MIN_SECONDS is the wait time between submissions. FROM_EMAIL should be an address on your own domain, otherwise many mail providers will block or filter the message. You can also edit the email and hours shown on the left side of the page in index.php.

When someone submits the form, process.php checks a CSRF token, a hidden honeypot field and a short rate limit, then validates the name, email, subject and message on the server. If anything is wrong, the visitor is sent back to the form with their text kept and a clear error under each field. If everything is fine, the message is emailed to you with the visitor's address set as Reply-To, so you can answer directly.

The form needs a host running PHP 8.1 or newer with mail sending enabled, since it uses the built-in mail function. It will not run on GitHub Pages because that service cannot execute PHP. To test it, upload the three files to the same folder on your web host and open index.php in the browser.
