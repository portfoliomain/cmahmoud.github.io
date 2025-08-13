<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & FAQ</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        .faq-section { padding: 20px; background-color: #f8f9fa; }
        .contact-section { padding: 20px; background-color: #ffffff; margin-top: 20px; border-top: 1px solid #ddd; }
        .panel-title a { text-decoration: none; display: block; width: 100%; padding: 10px; }
    </style>
</head>
<body>


<nav class="navbar navbar-inverse">
    <div class="container-fluid">
        <div class="navbar-header">
            <a class="navbar-brand" href="#">Nutrition & Gym System</a>
        </div>
        <ul class="nav navbar-nav">
            <li><a href="profile.php">Profile</a></li>
            <li><a href="view_user_plan.php">Nutrition Plans</a></li>
            <li><a href="uplan.php">Training Plans</a></li>
            <li><a href="auto_plan.php">Auto Generated Plans</a></li>
            <li><a href="show_chat.php">Live Chat</a></li>
            <li><a href="session_details.php">Sessions</a></li>
            <li class="active"><a href="help.php">Help</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <!-- FAQ Section -->
    <section class="faq-section">
        <h2>FAQ</h2>
        <div class="panel-group" id="accordion">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">
                            How do I create a personalized nutrition plan?
                        </a>
                    </h4>
                </div>
                <div id="collapse1" class="panel-collapse collapse in">
                    <div class="panel-body">Our system allows you to create a personalized nutrition plan based on your goals, dietary preferences, and workout schedule. Go to the 'Nutrition Plans' section to start.
                        <a href="view_user_plan.php"> Plans </a>
                    </div>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">
                            Can I track my workout progress?
                        </a>
                    </h4>
                </div>
                <div id="collapse2" class="panel-collapse collapse">
                    <div class="panel-body">Yes, in the 'Training Plans' section, you can log your workouts and track progress over time.
                    <a href="training.php"> Training Plans </a>
                    </div>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse3">
                            How can I contact my assigned coach?
                        </a>
                    </h4>
                </div>
                <div id="collapse3" class="panel-collapse collapse">
                    <div class="panel-body">You can communicate with your coach via the 'Live Chat' feature. Just navigate to the chat section and select your coach to start a conversation.</div>
                    <a href="chat.php"> Live Chat </a>

                </div>
            </div>


            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse4">
                            can i generate a nutrition plan for myself?
                        </a>
                    </h4>
                </div>
                <div id="collapse4" class="panel-collapse collapse">
                    <div class="panel-body">yes sutre you can create it based on your body details like the weight and height and more body details in this page : <a href="auto_plan.php"> Generate Auto Plan</a>.</div>
                </div>
            </div>



            <!-- Add more questions here if needed -->
        </div>
    </section>

    <!-- Contact Us Section -->
    <section class="contact-section">
        <h2>Didn’t get your answer? Contact Us!</h2>
        <form action="send_email.php" method="POST">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </section>
</div>


<style>

.contact-section h2{text-align:center}
.faq-section h2{text-align:center; margin-bottom:30px}
    
</style>
</body>
</html>
