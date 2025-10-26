<?php
/* Template Name: my created contact us */
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us</title>
    <style>
      /* Reset and base styling */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }


      /* Container */
      .contact-container {
        max-width: 700px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      }

      .contact-container h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
        border-bottom: none;   /* remove underline */
      }

      /* Remove unwanted underline from Contact Form 7 or theme */
      h1, h2 {
        border-bottom: none !important;
        text-decoration: none !important;
      }
      hr {
        display: none !important;
      }

      /* Form styling */
      .form-group {
        margin-bottom: 20px;
      }

      .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #444;
      }

      .form-group input,
      .form-group textarea {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        transition: border-color 0.3s ease;
      }

      .form-group input:focus,
      .form-group textarea:focus {
        border-color: #007bff;
      }
      /* Remove the box/line around Contact Form 7 fieldset */
.wpcf7 form fieldset {
  border: none !important;
  padding: 0 !important;
  margin: 0 !important;
}





      /* Submit button */
      button {
        width: 100px;
        padding: 12px;
        font-size: 18px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s ease;
      }

      button:hover {
        background-color: #0056b3;
      }

      /* Map section */
      .map-container {
        margin-top: 40px;
      }

      .map-container h2 {
        text-align: center;
        margin-bottom: 15px;
        color: #333;
        border-bottom: none;  /* remove underline */
      }

      .map-container iframe {
        width: 100%;
        height: 300px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border: none;
      }
    </style>
  </head>
  <body>
    <div class="contact-container">
      <h1>Contact Us</h1>
      <?php echo do_shortcode('[contact-form-7 id="4fbefc6" title="Contact us"]');?>


      <div class="map-container">
        <h2>Our Location</h2>
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3683.035594158832!2d88.31349917512055!3d22.612246779450897!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a02750ab1111111%3A0x9999999999999999!2sContai%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1690219799645!5m2!1sen!2sin"
          width="100%"
          height="300"
          style="border: 0"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>
    </div>
  </body>
</html>
<?php 
?>