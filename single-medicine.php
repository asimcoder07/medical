<php get_header();?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Medicine Page</title>
    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet" />
  </head>
  <body class="bg-light">
    <div class="container my-5">
      <!-- Heading -->
      <h1 class="text-center mb-4">Medicine Information</h1>

      <!-- First Row: Medicine Images -->
      <div class="row text-center mb-5">
        <div class="col-md-3 col-6 mb-3">
          <img src="<?php
echo get_template_directory_uri();
?>/assets/img/m1.jpeg" alt="#">
          <p class="mt-2">Amoxicillin</p>
        </div>
        <div class="col-md-3 col-6 mb-3">
          <img src="<?php
echo get_template_directory_uri();
?>/assets/img/m2.jpeg" alt="#">
          <p class="mt-2">Ibuprofen</p>
        </div>
        <div class="col-md-3 col-6 mb-3">
          <img src="<?php
echo get_template_directory_uri();
?>/assets/img/m3.jpeg" alt="#">
          <p class="mt-2">Paracetamol</p>
        </div>
        <div class="col-md-3 col-6 mb-3">
          <img src="<?php
echo get_template_directory_uri();
?>/assets/img/m4.jpeg" alt="#">
          <p class="mt-2">Cetrizine</p>
        </div>
      </div>

      <!-- Second Row: Medicine Details Table -->
      <div class="row">
        <div class="col-12">
          <table class="table table-bordered table-striped shadow">
            <thead class="table-primary">
              <tr>
                <th>Medicine Name</th>
                <th>Origin</th>
                <th>Power</th>
                <th>Uses</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Paracetamol</td>
                <td>India</td>
                <td>500 mg</td>
                <td>Used to reduce fever and relieve mild pain.</td>
              </tr>
              <tr>
                <td>Amoxicillin</td>
                <td>USA</td>
                <td>250 mg</td>
                <td>Used to treat bacterial infections.</td>
              </tr>
              <tr>
                <td>Cetrizine</td>
                <td>UK</td>
                <td>10 mg</td>
                <td>Used to treat allergies and cold symptoms.</td>
              </tr>
              <tr>
                <td>Ibuprofen</td>
                <td>Germany</td>
                <td>400 mg</td>
                <td>Used to reduce inflammation and relieve pain.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 </body>
</html>
<php get_footer();?>