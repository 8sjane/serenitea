<?php
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Serenitea | Terms and Conditions</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-terms">
    <div class="term-widget-wrap term-element-populated">

        <!-- Main Title -->
        <div class="elementor-element elementor-widget elementor-widget-heading">
            <div class="term-widget-container">
                <h1 class="term-heading-title term-size-default">Terms and Conditions</h1>
            </div>
        </div>

        <!-- Introduction -->
        <div class="elementor-element elementor-widget elementor-widget-text-editor">
            <div class="term-widget-container">
                These Terms and Conditions written on this web page shall manage your use of our website, Serenitea accessible at 
                <a href="https://iloveserenitea.com/">https://iloveserenitea.com/</a>.
                <br><br>
                These Terms shall apply fully and affect your use of this Website. By using this Website, you agree to accept all the terms and conditions written here. You must not use this Website if you disagree with any of our Terms and Conditions. We have generated this page with the help of the Terms And Conditions Template and the Terms and Conditions Generator. Minors or people below 18 years old cannot use this Website.
            </div>
        </div>

        <!-- Intellectual Property Rights -->
        <div class="elementor-element elementor-widget elementor-widget-heading">
            <div class="term-widget-container">
                <h2 class="term-heading-title term-size-default">Intellectual Property Rights</h2>
            </div>
        </div>
        <div class="elementor-element elementor-widget elementor-widget-text-editor">
            <div class="term-widget-container">
                Other than the content you own, under these Terms, Serenitea and/or its licensors own all the intellectual property rights and materials contained in this Website.
                <br><br>
                You are granted limited license only for purposes of viewing the material contained on this Website.
            </div>
        </div>

        <!-- Restrictions -->
        <div class="elementor-element elementor-widget elementor-widget-heading">
            <div class="term-widget-container">
                <h2 class="term-heading-title term-size-default">Restrictions</h2>
            </div>
        </div>
        <div class="elementor-element elementor-widget elementor-widget-text-editor">
            <div class="term-widget-container">
                We restrict you specifically from:
                <ul>
                    <li>Publishing any Website material in any other media;</li>
                    <li>Selling, sublicensing, and/or otherwise commercializing any Website material;</li>
                    <li>Publicly performing and/or showing any Website material;</li>
                    <li>Using this Website in any way that is or may be damaging to this Website;</li>
                    <li>Using this Website in any way that impacts user access to this Website;</li>
                    <li>Using this Website contrary to applicable laws and regulations, or in any way that may cause harm to the Website, or to any person or business entity;</li>
                    <li>Engaging in any data mining, data harvesting, data extracting, or any other similar activity;</li>
                    <li>Using this Website to engage in any advertising or marketing.</li>
                </ul>
                You are restricted to access certain areas of this Website and Serenitea may further restrict your access at any time. Any user ID and password you may have for this Website are confidential and you must maintain their confidentiality.
            </div>
        </div>

        <!-- Remaining Sections -->
        <?php
        $sections = [
            "Your Privacy" => 'Please refer to our <a href="privacy-policy.php">Privacy Policy</a>.',
            "Warranties" => 'This Website is provided “as is,” with all faults, and Serenitea expresses no representations or warranties, of any kind related to this Website or to the materials contained on this Website.',
            "Limitation of Liability" => 'In no event shall Serenitea, nor any of its officers, directors, and employees be held liable for anything arising out of or in any way connected with your use of this Website.',
            "Indemnification" => 'You hereby indemnify to the fullest extent Serenitea from and against any liabilities, costs, demands, causes of action, damages, and expenses arising from your breach of these Terms.',
            "Severability" => 'If any provision of these Terms is found to be invalid under any applicable law, such provisions shall be deleted without affecting the remaining provisions herein.',
            "Variation of Terms" => 'Serenitea is permitted to revise these Terms at any time as it sees fit, and by using this Website you are expected to review these Terms on a regular basis.',
            "Assignment" => 'Serenitea is allowed to assign, transfer, and subcontract its rights and/or obligations under these Terms without any notification. You may not assign, transfer, or subcontract your rights under these Terms.',
            "Entire Agreement" => 'These Terms constitute the entire agreement between Serenitea and you regarding your use of this Website.',
            "Governing Law and Jurisdiction" => 'These Terms shall be governed by and interpreted in accordance with the laws of the Philippines, and you submit to the non-exclusive jurisdiction of the courts located in the Philippines.'
        ];

        foreach ($sections as $title => $text) {
            echo '<div class="elementor-element elementor-widget elementor-widget-heading">
                    <div class="term-widget-container">
                        <h2 class="term-heading-title term-size-default">' . $title . '</h2>
                    </div>
                  </div>
                  <div class="elementor-element elementor-widget elementor-widget-text-editor">
                    <div class="term-widget-container">' . $text . '</div>
                  </div>';
        }
        ?>

    </div>
</div>

<?php
require 'footer.php';
?>
