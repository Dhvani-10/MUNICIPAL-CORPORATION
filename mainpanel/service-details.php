<html>
    <head>
        <?php include("csslink.php"); ?> 
    </head>    
    <body>
        <?php include("header.php"); ?> 
        <main class="main">

         <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
      <div class="container position-relative">
        <h1>Service Details</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="services.php">Services</a></li>
            <li class="current">Service Details</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

   <?php
$service = $_GET['service'] ?? 'urban';
?>

<section id="service-details" class="service-details section">
  <div class="container">
    <div class="row gy-4">

      <!-- LEFT SIDE -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">

         <?php if($service == 'water') { ?>

          <div class="services-list">
            <a class="active">Water Treatment Plants</a>
            <a>Pipeline Network Management</a>
            <a>Water Quality Monitoring</a>
            <a>Reservoir Maintenance</a>
            <a>Rainwater Harvesting Systems</a>
          </div>

          <h4>Reliable & Safe Water Distribution</h4>
          <p>
            Our department ensures continuous access to clean drinking water
            through advanced treatment plants, strong pipeline networks,
            and strict quality monitoring systems.
          </p>

        <?php } elseif($service == 'health') { ?>

          <div class="services-list">
            <a class="active">Health Inspections</a>
            <a>Vaccination Programs</a>
            <a>Disease Prevention Campaigns</a>
            <a>Food Safety Monitoring</a>
            <a>Public Health Awareness</a>
          </div>

          <h4>Protecting Community Health & Well-being</h4>
          <p>
            Public Health Services focus on disease prevention, sanitation
            monitoring, vaccination drives, and ensuring safe living
            conditions for all citizens.
          </p>

        <?php } elseif($service == 'safety') { ?>

          <div class="services-list">
            <a class="active">Emergency Response</a>
            <a>Fire Safety Services</a>
            <a>Disaster Preparedness</a>
            <a>Relief Operations</a>
            <a>Risk Assessment Programs</a>
          </div>

          <h4>Comprehensive Safety & Disaster Management</h4>
          <p>
            Our safety division prepares for emergencies, manages disaster
            response operations, and ensures quick relief and recovery
            support during critical situations.
          </p>

        <?php } elseif($service == 'environment') { ?>

          <div class="services-list">
            <a class="active">Waste Collection</a>
            <a>Street Cleaning Services</a>
            <a>Recycling Programs</a>
            <a>Pollution Control</a>
            <a>Green City Initiatives</a>
          </div>

          <h4>Clean & Sustainable Environmental Management</h4>
          <p>
            Environmental Services promote cleanliness, efficient waste
            management, recycling initiatives, and eco-friendly urban
            development practices.
          </p>

        <?php } ?>

      </div>

      <!-- RIGHT SIDE -->
      <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">

        <?php if($service == 'water') { ?>
          <img src="assets/img/s3.jpg" class="img-fluid services-img" alt="">
          <h3>Water Supply & Management Services</h3>
          <p>
            From sourcing and purification to distribution and monitoring,
            our water management system guarantees safe, reliable, and
            sustainable water supply for households and businesses.
          </p>
          <ul>
            <li><i class="bi bi-check-circle"></i> 24/7 clean water supply monitoring</li>
            <li><i class="bi bi-check-circle"></i> Advanced water purification systems</li>
            <li><i class="bi bi-check-circle"></i> Leakage detection & pipeline maintenance</li>
            <li><i class="bi bi-check-circle"></i> Water conservation initiatives</li>
          </ul>

        <?php } elseif($service == 'health') { ?>
          <img src="assets/img/s4.jpg" class="img-fluid services-img" alt="">
          <h3>Public Health Services</h3>
          <p>
            We conduct regular health inspections, vaccination campaigns,
            food safety checks, and awareness programs to ensure a healthy
            and safe community environment.
          </p>
          <ul>
            <li><i class="bi bi-check-circle"></i> Routine public health inspections</li>
            <li><i class="bi bi-check-circle"></i> Vaccination & immunization drives</li>
            <li><i class="bi bi-check-circle"></i> Disease prevention awareness campaigns</li>
            <li><i class="bi bi-check-circle"></i> Food safety & hygiene monitoring</li>
          </ul>

        <?php } elseif($service == 'safety') { ?>
          <img src="assets/img/s5.png" class="img-fluid services-img" alt="">
          <h3>Safety & Disaster Management Services</h3>
          <p>
            We ensure emergency preparedness through training programs,
            rapid response teams, fire safety systems, and disaster
            mitigation strategies.
          </p>
          <ul>
            <li><i class="bi bi-check-circle"></i> Rapid emergency response teams</li>
            <li><i class="bi bi-check-circle"></i> Fire safety & rescue operations</li>
            <li><i class="bi bi-check-circle"></i> Disaster preparedness programs</li>
            <li><i class="bi bi-check-circle"></i> Community safety awareness training</li>
          </ul>

        <?php } elseif($service == 'environment') { ?>
          <img src="assets/img/s2.jpg" class="img-fluid services-img" alt="">
          <h3>Environmental & Sanitation Services</h3>
          <p>
            Our sanitation teams maintain city cleanliness through waste
            collection, recycling initiatives, pollution monitoring, and
            sustainable environmental practices.
          </p>
          <ul>
            <li><i class="bi bi-check-circle"></i> Efficient waste collection system</li>
            <li><i class="bi bi-check-circle"></i> Recycling & eco-friendly initiatives</li>
            <li><i class="bi bi-check-circle"></i> Pollution monitoring & control</li>
            <li><i class="bi bi-check-circle"></i> Clean & green city campaigns</li>
          </ul>
        <?php } ?>

      </div>

    </div>
  </div>
</section>
    </main>
           <?php include("footer.php"); ?>
           <?php include("jslink.php"); ?>
    </body>
</html>   