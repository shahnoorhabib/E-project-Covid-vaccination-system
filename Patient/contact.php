<?php

require_once 'includes/config.php';

$success_message = "";
$error_message = "";

// Form Submit
if(isset($_POST['submit']))
{
    $name = clean($conn, $_POST['name'] ?? '');
    $phone = clean($conn, $_POST['phone'] ?? '');
    $email = clean($conn, $_POST['email'] ?? '');
    $query_type = clean($conn, $_POST['query_type'] ?? '');
    $subject = clean($conn, $_POST['subject'] ?? '');
    $message = clean($conn, $_POST['message'] ?? '');

    if(
        !empty($name) &&
        !empty($phone) &&
        !empty($email) &&
        !empty($query_type) &&
        !empty($subject) &&
        !empty($message)
    )
    {
        $stmt = $conn->prepare("INSERT INTO contact_messages (full_name, phone, email, query_type, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $name, $phone, $email, $query_type, $subject, $message);

        if($stmt->execute())
        {
            $success_message = "Your form has been submitted successfully. Hospital will contact you soon.";
        }
        else
        {
            $error_message = "Something went wrong. Please try again.";
        }
    }
    else
    {
        $error_message = "All fields are required.";
    }
}

include 'header.php';

?>

<div class="hero-v1" style="min-height:40vh;">
    <div class="container text-center">
        <span class="d-block subheading">Get In Touch</span>
        <h1 class="heading mb-3">Contact Vaccination Centre</h1>
        <p>Our team is available 24/7 to assist with appointments, queries, and emergencies.</p>
    </div>
</div>

<div class="site-section" style="background:#fff;">
    <div class="container">

        <div class="row">

            <div class="col-lg-4 mb-5" data-aos="fade-right">

                <div class="quick-contact">
                    <h4 class="font-weight-bold mb-4 text-blue">Quick Contact</h4>

                    <div class="d-flex mb-3">
                        <span class="icon-phone mr-3"></span>
                        <div>
                            <strong>Helpline</strong><br>
                            <a href="tel:1800-26843">1800-COVID (1800-26843)</a>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <span class="icon-envelope mr-3"></span>
                        <div>
                            <strong>Email</strong><br>
                            <a href="mailto:info@vacciportal.pk">info@vacciportal.pk</a>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <span class="icon-map-marker mr-3"></span>
                        <div>
                            <strong>Main Centre</strong><br>
                            <address>
                                Civil Hospital, M.A. Jinnah Road<br>
                                Karachi, Sindh 74400
                            </address>
                        </div>
                    </div>

                    <div class="d-flex">
                        <span class="icon-clock-o mr-3"></span>
                        <div>
                            <strong>Working Hours</strong><br>
                            <address>
                                Mon–Sat: 8AM – 8PM<br>
                                Sundays & Emergencies: 24/7
                            </address>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3" style="background:#f4f8ff;border-radius:12px;">
                    <h6 class="font-weight-bold text-blue mb-2">
                        📍 Vaccination Centres
                    </h6>

                    <ul class="list-unstyled mb-0" style="font-size:.84rem;">
                        <li class="mb-1">🏥 Civil Hospital — Main Branch</li>
                        <li class="mb-1">🏥 District Health Centre North</li>
                        <li class="mb-1">🏥 Community Health Unit South</li>
                        <li class="mb-1">🚐 Mobile Vaccination Van</li>
                    </ul>
                </div>

            </div>

            <div class="col-lg-8" data-aos="fade-left">

                <div class="appt-card">

                    <h4 class="font-weight-bold mb-4">
                        Send Us a Message
                    </h4>

                    <?php if(!empty($success_message)) { ?>
                        <div class="alert alert-success">
                            <?php echo $success_message; ?>
                        </div>
                    <?php } ?>

                    <?php if(!empty($error_message)) { ?>
                        <div class="alert alert-danger">
                            <?php echo $error_message; ?>
                        </div>
                    <?php } ?>

                    <form action="" method="post">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Full Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Your full name"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone Number</label>
                                <input
                                    type="tel"
                                    name="phone"
                                    class="form-control"
                                    placeholder="+92 300 0000000"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email Address</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="you@email.com"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Query Type</label>
                                <select
                                    name="query_type"
                                    class="form-control"
                                    required>

                                    <option value="">Select Query Type</option>
                                    <option>Appointment Booking</option>
                                    <option>Vaccine Information</option>
                                    <option>Certificate Request</option>
                                    <option>Side Effects Query</option>
                                    <option>Emergency</option>

                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label>Subject</label>
                                <input
                                    type="text"
                                    name="subject"
                                    class="form-control"
                                    placeholder="Brief subject..."
                                    required>
                            </div>

                            <div class="col-12 mb-3">
                                <label>Message</label>
                                <textarea
                                    name="message"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Describe your query in detail..."
                                    required></textarea>
                            </div>

                            <div class="col-12 text-center mt-2">
                                <button
                                    type="submit"
                                    name="submit"
                                    class="btn btn-primary px-5 py-3"
                                    style="font-size:1rem;">
                                    📤 Send Message
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
```
