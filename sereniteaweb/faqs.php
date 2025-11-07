<?php
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Serenitea | FAQs</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-faqs">
    <div class="faq-widget-wrap faq-element-populated">

        <!-- Main Title -->
        <div class="elementor-element elementor-widget elementor-widget-heading">
            <div class="faq-widget-container">
                <h1 class="faq-heading-title faq-size-default">Frequently Asked Questions (FAQs)</h1>
            </div>
        </div>

        <!-- Introduction -->
        <div class="elementor-element elementor-widget elementor-widget-text-editor">
            <div class="faq-widget-container">
                Here are some of the most common questions about Serenitea and our services. Click on a question to see the answer.
            </div>
        </div>

        <?php
        // Define FAQs as an associative array
        $faqs = [
            "How can I place an order?" => "You can place an order directly on our website or through our official app. Simply choose your favorite drinks and checkout using your preferred payment method.",
            "What payment methods do you accept?" => "We accept Credit/Debit cards, GCash, PayMaya, and cash on delivery (for select locations).",
            "How long does delivery take?" => "Delivery usually takes 30-60 minutes depending on your location and order volume.",
            "Can I modify my order after placing it?" => "Unfortunately, we cannot modify orders after they have been confirmed. Please double-check your order before checkout.",
            "Do you have a loyalty program?" => "Yes! You can earn points with every purchase which can be redeemed for discounts and freebies. Check the Loyalty section in your account for details.",
            "What is your refund policy?" => "Refunds are available only for incorrect or damaged items. Please contact our support team within 24 hours of receiving your order.",
            "Are your drinks customizable?" => "Yes! You can customize sugar level, ice level, and toppings for most drinks."
        ];

        // Loop through FAQs and display them
        foreach ($faqs as $question => $answer) {
            echo '<div class="elementor-element elementor-widget elementor-widget-heading">
                    <div class="faq-widget-container">
                        <h2 class="faq-heading-title faq-size-default">' . $question . '</h2>
                    </div>
                  </div>
                  <div class="elementor-element elementor-widget elementor-widget-text-editor">
                    <div class="faq-widget-container">' . $answer . '</div>
                  </div>';
        }
        ?>

    </div>
</div>

<?php
require 'footer.php';
?>

