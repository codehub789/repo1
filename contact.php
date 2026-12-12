<?php
$pageTitle = "Contact Us";
include "includes/header.php";
?>

<section class="contact-container">

    <div class="contact-heading">
        <h2>Contact Us</h2>
        <p>Have a question? We'd love to hear from you.</p>
    </div>

    <form action="process/contact_process.php" method="POST">

        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >
        </div>

        <div class="form-group">
            <label for="subject">Subject</label>
            <input
                type="text"
                id="subject"
                name="subject"
                placeholder="Enter subject"
                required
            >
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea
                id="message"
                name="message"
                rows="5"
                placeholder="Write your message..."
                required
            ></textarea>
        </div>

        <button type="submit" name="submit">
            Send Message
        </button>

    </form>

</section>

<?php include "includes/footer.php"; ?>