<!DOCTYPE html>
  <html lang="en">

  <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Tour and Travel Management Website </title>

  <!-- swiper cdn link -->
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

  <!-- font awesome cdn link  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

  <!-- custom css file link  -->
  <link rel="stylesheet" href="styles.css">

  </head>

  <body>
    <!-- header section starts -->
<header>
    <div id="menu-bar" class="fas fa-bars"></div>
    <a href="#" class="logo"><span>T</span>ravel</a>
    
    <nav class="navbar">
      <a href="#home">Home</a>
      <a href="#book">Book</a>
      <a href="#packages">Packages</a>
      <a href="#services">Services</a>
      <a href="#gallery">Gallery</a>
      <a href="#review">Review</a>
      <a href="#contact">Contact</a>
    </nav>
  
    <div class="icons">
      <?php session_start(); if(isset($_SESSION['user_id'])): ?>
      <a href="logout.php" class="fas fa-sign-out-alt" title="Logout"></a>
      <?php else: ?>
      <a href="login.html" class="fas fa-user" title="Login"></a>
      <?php endif; ?>
    </div>
  
  </header>
  <!-- header section ends -->

<!-- home section starts --> 
<section class="home" id="home">
    <div class="content">
        <h3>TIRED OF A BUSY LIFE..???</h3>
        <p>TAKE A BREAK & A RELAX TOUR......</p>
        <a href="#packages" class="btn">discover more</a>
    </div>
    
    <div class="controls">
        <span class="vid-btn active" data-src="images/vid-1.mp4"></span>
        <span class="vid-btn" data-src="images/vid-2.mp4"></span>
        <span class="vid-btn" data-src="images/vid-3.mp4"></span>
        <span class="vid-btn" data-src="images/vid-4.mp4"></span>
        <span class="vid-btn" data-src="images/vid-5.mp4"></span>
    </div>
    
    <div class="video-container">
        <video src="images/vid-1.mp4" id="video-slider" loop autoplay muted></video>
    </div>
</section>

   <!--home section ends-->

<!-- book section starts -->
<section class="book" id="book">
    <h1 class="heading">
        <span>b</span>
        <span>o</span>
        <span>o</span>
        <span>k</span>
        <span class="space"></span>
        <span>n</span>
        <span>o</span>
        <span>w</span>
    </h1>
    <div class="row">
        <div class="image">
            <img src="images/booking.jpg" alt="Booking illustration">
        </div>
        <form action="booking.php" method="POST">
            <div class="inputbox">
                <h3>Where to</h3>
                <input type="text" id="place-name" name="place_name" placeholder="Place name" readonly required>
            </div>
            <div class="inputbox">
                <h3>How many</h3>
                <input type="number" id="number-of-guests" name="number_of_guests" placeholder="Number of guests" min="1" required>
            </div>
            <div class="inputbox">
                <h3>Arrivals</h3>
                <input type="date" name="arrival_date" required>
            </div>
            <div class="inputbox">
                <h3>Leaving</h3>
                <input type="date" name="leaving_date" required>
            </div>
            <div class="inputbox">
                <h3>Cost</h3>
                <input type="text" id="cost" name="total_cost" placeholder="$" readonly required>
            </div>
            <input type="submit" class="btn" value="Book Now">
        </form>
        
        <script>
        // Function to get URL parameters
        function getURLParameter(name) {
            const params = new URLSearchParams(window.location.search);
            return params.get(name);
        }
        
        // Function to update the cost dynamically
        function updateCost() {
            const baseCost = parseFloat(getURLParameter('cost')) || 0; // Get base cost from URL
            const numberOfGuests = parseInt(document.getElementById('number-of-guests').value) || 1; // Default to 1 guest if empty
        
            // Calculate the total cost
            const totalCost = baseCost * numberOfGuests;
        
            // Update the cost field with the calculated value
            document.getElementById('cost').value = totalCost + '$';
        }
        
        // Auto-fill form fields when the page loads
        document.addEventListener('DOMContentLoaded', function () {
            // Get parameters from the URL
            const cost = getURLParameter('cost');
            const destination = getURLParameter('destination');
        
            // Fill in the cost if it exists
            if (cost) {
                document.getElementById('cost').value = cost + '$'; // Add the dollar sign at the end
            }
        
            // Fill in the destination (place name) if it exists
            if (destination) {
                document.getElementById('place-name').value = destination;
            }
        
            // Add an event listener to update the cost when the number of guests changes
            document.getElementById('number-of-guests').addEventListener('input', updateCost);
        });
        </script>
        
        
    </div>
</section>
<!-- book section ends -->



<!-- Packages Section Starts -->
<section class="packages" id="packages">
  <h1 class="heading">
      <span>p</span>
      <span>a</span>
      <span>c</span>
      <span>k</span>
      <span>a</span>
      <span>g</span>
      <span>e</span>
      <span>s</span>
  </h1>

  <!-- Filter Container -->
<div class="filter-container">
    <select id="filterDestination">
        <option value="all">All Destinations</option>
        <option value="canada">Canada</option>
        <option value="hawaii">Hawaii</option>
        <option value="maldives">Maldives</option>
        <option value="southkorea">South Korea</option>
        <option value="malaysia">Malaysia</option>
        <option value="japan">Japan</option>
        <option value="singapore">Singapore</option>
        <option value="spain">Spain</option>
        <option value="italy">Italy</option>
        <option value="dubai">Dubai</option>
        <option value="france">France</option>
        <option value="china">China</option>
    </select>
</div>

<!-- <div class="filter-container">
    <div class="sort-price">
        <button id="sort-asc">Sort by Price: Low to High</button>
        <button id="sort-desc">Sort by Price: High to Low</button>
    </div>
</div> -->

  <div class="box-container">
      <!-- Box 1: Canada -->
      <div class="box" data-destination="canada">
          <div class="discount-badge">20% OFF</div>
          <img src="images/p-1.jpg" alt="Canada">
          <div class="content">
              <h3><i class="fas fa-map-marker-alt"></i> Canada</h3>
              <p>Discover the wonders of Canada, from scenic mountains to vibrant cities. Explore our exciting adventure package to learn more!</p>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
              </div>
              <a href="#" class="btn" id="canadaDetails">Learn More</a>
          </div>

          <!-- Hidden Back Content (Flip Card) -->
          <div class="back-content">
              <h4>Canada Adventure</h4>
              <ul>
                  <li>7 Days / 6 Nights</li>
                  <li>Includes City Tours</li>
                  <li>Free Airport Pickup</li>
              </ul>
              <a href="canada.html" class="btn">Learn More</a>
          </div>
      </div>

      <!-- Box 2: Hawaii -->
      <div class="box" data-destination="hawaii">
          <div class="discount-badge">10% OFF</div>
          <img src="images/p-2.jpeg" alt="Hawaii">
          <div class="content">
              <h3><i class="fas fa-map-marker-alt"></i> Hawaii</h3>
              <p>Explore the tropical paradise of Hawaii! Click below to see our luxury island vacation packages and exclusive offers.</p>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
              </div>
              <a href="#" class="btn" id="hawaiiDetails">Learn More</a>
          </div>

          <div class="back-content">
              <h4>Hawaii Getaway</h4>
              <ul>
                  <li>5 Days / 4 Nights</li>
                  <li>Luxury Resort Stay</li>
                  <li>Free Surf Lessons</li>
              </ul>
              <a href="hawaii.html" class="btn">Learn More</a>
          </div>
      </div>

      <!-- Box 3: Maldives -->
      <div class="box" data-destination="maldives">
          <div class="discount-badge">15% OFF</div>
          <img src="images/p-3.jpeg" alt="Maldives">
          <div class="content">
              <h3><i class="fas fa-map-marker-alt"></i> Maldives</h3>
              <p>Experience luxury in the Maldives! Click below for more information about our exclusive water villa package.</p>
              <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
              </div>
              <a href="#" class="btn" id="maldivesDetails">Learn More</a>
          </div>

          <div class="back-content">
              <h4>Maldives Escape</h4>
              <ul>
                  <li>4 Days / 3 Nights</li>
                  <li>Water Villa</li>
                  <li>Free Snorkeling</li>
              </ul>
              <a href="maldives.html" class="btn">Learn More</a>
          </div>
      </div>

      <!-- Box: South Korea -->
      <div class="box" data-destination="southkorea">
        <div class="discount-badge">15% OFF</div>
        <img src="https://media.cntraveler.com/photos/5a70f9d68af0dc48d25daf9f/16:9/w_4447,h_2501,c_limit/Haedong-Yonggungsa-Temple-GettyImages-874460458.jpg" alt="South Korea">
        <div class="content">
            <h3><i class="fas fa-map-marker-alt"></i> South Korea</h3>
            <p>Immerse yourself in the vibrant culture of South Korea. Click below to explore this exciting travel package.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="#" class="btn" id="SouthKoreaDetails">Learn More</a>
        </div>
        <div class="back-content">
            <h4>South Korea Experience</h4>
            <ul>
                <li>6 Days / 5 Nights</li>
                <li>Cultural Tours</li>
                <li>Traditional Food Tasting</li>
            </ul>
            <a href="southkorea.html" class="btn">View Package</a>
        </div>
    </div>

    <!-- Box: Malaysia -->
    <div class="box" data-destination="malaysia">
        <div class="discount-badge">10% OFF</div>
        <img src="https://www.passportsandpreemies.com/wp-content/uploads/2024/02/dji_fly_20240205_171246_267_1707124379391_photo_optimized-1440x810.jpg" alt="Malaysia">
        <div class="content">
            <h3><i class="fas fa-map-marker-alt"></i> Malaysia</h3>
            <p>Discover the beauty of Malaysia! Find out more about this exclusive travel experience.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="#" class="btn" id="malaysiaDetails">Learn More</a>
        </div>
        <div class="back-content">
            <h4>Malaysia Tour</h4>
            <ul>
                <li>5 Days / 4 Nights</li>
                <li>Visit Kuala Lumpur</li>
                <li>Nature Excursions</li>
            </ul>
            <a href="malaysia.html" class="btn">View Package</a>
        </div>
    </div>

    <!-- Box: Japan -->
    <div class="box" data-destination="japan">
        <div class="discount-badge">12% OFF</div>
        <img src="https://wanderlustcrew.com/wp-content/uploads/2023/03/Most-Beautiful-Places-in-Japan-Himeji-castle.jpeg" alt="Japan">
        <div class="content">
            <h3><i class="fas fa-map-marker-alt"></i> Japan</h3>
            <p>Experience the best of Japan from historic temples to modern marvels. Learn more about this travel adventure!</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="#" class="btn" id="JapanDetails">Learn More</a>
        </div>
        <div class="back-content">
            <h4>Japan Highlights</h4>
            <ul>
                <li>7 Days / 6 Nights</li>
                <li>Tokyo and Kyoto Tours</li>
                <li>Japanese Cuisine Experience</li>
            </ul>
            <a href="japan.html" class="btn">View Package</a>
        </div>
    </div>

    <!-- Box: Singapore -->
    <div class="box" data-destination="singapore">
        <div class="discount-badge">18% OFF</div>
        <img src="https://www.hlas.com.sg/singapore-travel-pass/images/articles_images/visiting-singapore-attractions.jpg" alt="Singapore">
        <div class="content">
            <h3><i class="fas fa-map-marker-alt"></i> Singapore</h3>
            <p>Discover the vibrant cityscape of Singapore! Click below to explore the details of this amazing offer.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="#" class="btn" id="SingaporeDetails">Learn More</a>
        </div>
        <div class="back-content">
            <h4>Singapore Adventure</h4>
            <ul>
                <li>5 Days / 4 Nights</li>
                <li>Includes City Tours</li>
                <li>Free Airport Transfer</li>
            </ul>
            <a href="singapore.html" class="btn">View Package</a>
        </div>
    </div>
<!-- BOX==CHINA -->
    <div class="box" data-destination="china">
      <div class="discount-badge">15% OFF</div>
      <img src="https://media.timeout.com/images/106003868/750/562/image.jpg" alt="China">
      <div class="content">
          <h3><i class="fas fa-map-marker-alt"></i>China</h3>
          <p>Discover the dazzling skyline and rich culture of China! Click below to explore this vibrant travel package.</p>
          <div class="stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
          </div>
          <a href="#" class="btn" id="China">Learn More</a>
      </div>
      <div class="back-content">
        <h4>China Getaway</h4>
        <ul>
            <li>4 Days / 3 Nights</li>
            <li>Includes City Tours</li>
            <li>Free Local SIM Card</li>
        </ul>
        <a href="china.html" class="btn">View Package</a>
    </div>
  </div>

    <!-- Box: Spain -->
    <div class="box" data-destination="spain">
        <div class="discount-badge">20% OFF</div>
        <img src="https://media.restless.co.uk/uploads/2023/07/calella-de-palafrugell-costa-brava.jpg" alt="Spain">
        <div class="content">
            <h3><i class="fas fa-map-marker-alt"></i> Spain</h3>
            <p>Discover the charm of Spain, from flamenco to fiesta! Explore more about this immersive travel package.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="#" class="btn" id="SpainDetails">Learn More</a>
        </div>
        <div class="back-content">
            <h4>Spain Fiesta</h4>
            <ul>
                <li>7 Days / 6 Nights</li>
                <li>Includes Flamenco Show</li>
                <li>Gourmet Tapas Tour</li>
            </ul>
            <a href="spain.html" class="btn">View Package</a>
        </div>
    </div>

    <!-- Box: Italy -->
    <div class="box" data-destination="italy">
        <div class="discount-badge">15% OFF</div>
        <img src="https://i.ytimg.com/vi/3QtIFRwcccQ/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLAoA8UuZGoYubstX1oC9SNkfCljZQ" alt="Italy">
        <div class="content">
            <h3><i class="fas fa-map-marker-alt"></i> Italy</h3>
            <p>Experience the romance of Italy, from Venice to Rome. Click below to learn more about this unforgettable journey.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="#" class="btn" id="ItalyDetails">Learn More</a>
        </div>
        <div class="back-content">
            <h4>Italian Romance</h4>
            <ul>
                <li>7 Days / 6 Nights</li>
                <li>Includes Gondola Ride</li>
                <li>Wine Tasting Tour</li>
            </ul>
            <a href="italy.html" class="btn">View Package</a>
        </div>
    </div>
    <!-- Box: France -->
    <div class="box" data-destination="france">
      <div class="discount-badge">18% OFF</div>
      <img src="https://acko-cms.ackoassets.com/places_to_visit_in_france_af754db782.png" alt="France">
      <div class="content">
          <h3><i class="fas fa-map-marker-alt"></i> France</h3>
          <p>Immerse yourself in the romance and culture of France, from the Eiffel Tower to world-class cuisine.</p>
          <div class="stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
          </div>
          <a href="#" class="btn" id="FranceDetails">Learn More</a>
      </div>
      <div class="back-content">
        <h4>French Escape</h4>
        <ul>
            <li>6 Days / 5 Nights</li>
            <li>Includes Wine Tasting</li>
            <li>Guided Tours of Major Landmarks</li>
        </ul>
        <a href="france.html" class="btn">View Package</a>
    </div>
  </div>
    <!-- Box: Dubai -->
    <div class="box" data-destination="dubai">
        <div class="discount-badge">10% OFF</div>
        <img src="https://www.timeoutdubai.com/cloud/timeoutdubai/2022/02/18/Burj-Khalifa-1024x768.jpg" alt="Dubai">
        <div class="content">
            <h3><i class="fas fa-map-marker-alt"></i> Dubai</h3>
            <p>Enjoy the luxury and excitement of Dubai! Click below to discover this premium travel package.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="#" class="btn" id="DubaiDetails">Learn More</a>
        </div>
        <div class="back-content">
            <h4>Dubai Extravaganza</h4>
            <ul>
                <li>6 Days / 5 Nights</li>
                <li>Desert Safari Included</li>
                <li>Luxury Hotel Stay</li>
            </ul>
            <a href="dubai.html" class="btn">View Package</a>
        </div>
    </div>
</div>
</section>
<script>
document.getElementById('filterDestination').addEventListener('change', function () {
    const selectedDestination = this.value; // Get selected destination value
    const packageSection = document.querySelector('.box-container'); // Only target the boxes in the packages section
    const boxes = packageSection.querySelectorAll('.box'); // Select boxes in the packages section

    boxes.forEach(box => {
        // Show box if it matches the selected destination or if "all" is selected
        if (selectedDestination === 'all' || box.dataset.destination === selectedDestination) {
            box.style.display = 'block';
        } else {
            box.style.display = 'none';
        }
    });
});
</script>
<!-- Packages Section Ends -->
 
   <!-- Services Section Starts -->
<section class="services" id="services">
    <h1 class="heading">
        <span>s</span>
        <span>e</span>
        <span>r</span>
        <span>v</span>
        <span>i</span>
        <span>c</span>
        <span>e</span>
        <span>s</span>
    </h1>

    <div class="box-container">
        <div class="box">
            <i class="fas fa-hotel"></i>
            <h3>Affordable Hotels</h3>
            <p>Discover a range of budget-friendly hotels that provide comfort and quality service. Enjoy your stay without breaking the bank.</p>
        </div>
        
        <div class="box">
            <i class="fas fa-utensils"></i>
            <h3>Food and Drinks</h3>
            <p>Savor delicious local cuisines and refreshing drinks at various dining spots. Experience culinary delights tailored for every palate.</p>
        </div>
        
        <div class="box">
            <i class="fas fa-bullhorn"></i>
            <h3>Safety Guide</h3>
            <p>Your safety is our priority. Our knowledgeable guides provide essential tips and support to ensure a secure and enjoyable experience.</p>
        </div>
        
        <div class="box">
            <i class="fas fa-globe-asia"></i>
            <h3>Around the World</h3>
            <p>Explore breathtaking destinations across the globe. From iconic landmarks to hidden gems, your next adventure awaits.</p>
        </div>
        
        <div class="box">
            <i class="fas fa-plane"></i>
            <h3>Fastest Travel</h3>
            <p>Enjoy efficient travel arrangements with our expert planners. Get to your destination quickly and comfortably, maximizing your time.</p>
        </div>
        
        <div class="box">
            <i class="fas fa-hiking"></i>
            <h3>Adventures</h3>
            <p>Embark on thrilling adventures that challenge and inspire. From hiking to watersports, experience the excitement of exploration.</p>
        </div>
        <div class="box">
            <i class="fas fa-headset"></i> <!-- Use a headset icon for support -->
            <h3>24/7 Support</h3>
            <p>We are here for you around the clock! Whether you need assistance or have questions, our dedicated support team is just a call away.</p>
        </div>
        <div class="box">
            <i class="fas fa-map-marked-alt"></i> <!-- Use a map marker icon for best destinations -->
            <h3>Best Destinations</h3>
            <p>Explore our curated list of the best travel destinations around the world. Each location offers unique experiences and unforgettable memories.</p>
        </div>
        
    </div>
</section>
<!-- Services Section Ends -->


<!-- gallery section starts -->
<section class="gallery" id="gallery">
    <h1 class="heading">
        <span>g</span>
        <span>a</span>
        <span>l</span>
        <span>l</span>
        <span>e</span>
        <span>r</span>
        <span>y</span>
    </h1>
    <div class="box-container">
        <div class="box">
            <img src="images/g-1.jpg" alt="">
            <div class="content">
                <h3>Zarautz beach,Spain</h3>
                <p>Zarautz Beach in Spain is a stunning, long stretch of golden sand, renowned for surfing and vibrant seaside atmosphere.</p>
            </div>
        </div>
        <div class="box">
            <img src="images/g-2.jpg" alt="">
            <div class="content">
                <h3>Egypt Pyramids</h3>
                <p>The Ancient Egyptian Pyramids are monumental tombs, symbolizing the grandeur and engineering prowess of the pharaohs' reign.</p>
              
            </div>
        </div>
        <div class="box">
            <img src="images/g-3.jpg" alt="">
            <div class="content">
                <h3>Cappadocia,Turkey</h3>
                <p>Cappadocia, Turkey, is famous for its otherworldly landscape of fairy chimneys, ancient cave dwellings, and hot air balloon-filled skies.</p>
                
            </div>
        </div>
        <div class="box">
            <img src="images/g-4.jpg" alt="">
            <div class="content">
                <h3>Hanifaru bay kihaa,Maldives</h3>
                <p>Hanifaru Bay in the Maldives is a UNESCO Biosphere Reserve, famed for its seasonal gatherings of manta rays and whale sharks</p>
            </div>
        </div>
        <div class="box">
            <img src="images/g-5 .jpg" alt="">
            <div class="content">
                <h3>Petronas Twin Towers,Malaysia</h3>
                <p>The Petronas Twin Towers in Malaysia are iconic skyscrapers, once the tallest in the world, known for their sleek design and skybridge.</p>
            </div>
        </div>
        <div class="box">
            <img src="images/g-6.jpg" alt="">
            <div class="content">
                <h3>Khao Sok National Park,Thailand</h3>
                <p>Khao Sok the most popular one in Thailand. The park is popular for it's tropical forests, wildlife, trails, caves and rafthouses on Cheow Lan Lake.</p>
                
            </div>
        </div>
        <div class="box">
            <img src="images/g-7.jpeg" alt="">
            <div class="content">
                <h3>Niagara Falls,Canada</h3>
                <p>Niagara Falls in Canada is a breathtaking natural wonder, famous for its massive waterfalls and stunning views that attract millions of visitors each year. </p>
                
            </div>
        </div>
        <div class="box">
            <img src="images/g-8.jpg" alt="">
            <div class="content">
                <h3>Honolulu Oahu,Hawaii</h3>
                <p>Honolulu, the Capital city of the island of Oahu is one of my favourite places to visit.Non-stop flights operate from Vancouver,in a bustling beach city with all the amenities of the modern world, set in a tropical paradise.</p>
                
            </div>
        </div>
        <div class="box">
            <img src="images/g-9.jpg" alt="">
            <div class="content">
                <h3>Burj Al Arab Jumeirah,Dubai</h3>
                <p>Located on its own island, Burj Al Arab Jumeirah features suites overlooking the sea, 8 signature restaurants and a full-service spa.</p>
                
            </div>
        </div>
        <div class="box">
            <img src="images/g-10.jpeg" alt="">
            <div class="content">
                <h3>Aspire Park,Qatar </h3>
                <p>The lush 88-hectare Aspire Park is a popular events hub and offers fun for everyone: sprawling lawns, play areas, running tracks, workout equipment</p>
                
            </div>
        </div>
        <div class="box">
            <img src="images/g-11.jpg" alt="">
            <div class="content">
                <h3>Seoul,South Korea</h3>
                <p>Seoul, South Korea, is a vibrant metropolis that beautifully blends modern skyscrapers, rich history, and a lively cultural scene.</p>
                
            </div>
        </div>
        <div class="box">
            <img src="images/g-12.jpg" alt="">
            <div class="content">
                <h3> Harbour Bridge,Sydney </h3>
                <p>The bridge is a key feature of Sydney's skyline and is often used in photography, film, and art. It also hosts annual events, such as fireworks displays on New Year's Eve.</p>
                
            </div>
        </div>
        <div class="box">
          <img src="images/g-13.jpg" alt="">
          <div class="content">
              <h3>Wiltshire,England</h3>
              <p>Stonehenge is a prehistoric megalithic structure on Salisbury Plain in Wiltshire, England, two miles (3 km) west of Amesbury.</p>
              
          </div>
      </div>
      <div class="box">
        <img src="images/g-14.jpg" alt="">
        <div class="content">
            <h3>Azad Kashmir,Pakistan</h3>
            <p>Azad Kashmir is a picturesque region in Pakistan known for its stunning mountainous landscapes, lush green valleys, and rich cultural heritage.</p>
            
        </div>
    </div>
    <div class="box">
      <img src="images/g-15.jpg" alt="">
      <div class="content">
          <h3>Bali,Indonesia</h3>
          <p>Bali is an Indonesian island famous for its stunning beaches, vibrant culture, and lush landscapes, attracting tourists from around the world.</p>
      </div>
  </div>
  <div class="box">
    <img src="https://plus.unsplash.com/premium_photo-1661964177687-57387c2cbd14?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
    <div class="content">
        <h3>Mount Fuji,Japan</h3>
        <p>Mount Fuji, Japan's highest peak, is a majestic, snow-capped volcano revered for its beauty and cultural significance.</p>
    </div>
</div>
<div class="box">
    <img src="https://images.unsplash.com/photo-1541267226650-673e4bc869c7?q=80&w=1932&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
    <div class="content">
        <h3>Marina Bay,Singapore</h3>
        <p>Marina Bay in Singapore is a dazzling waterfront area known for its futuristic skyline, iconic landmarks, and vibrant nightlife.</p>
    </div>
</div>
<div class="box">
    <img src="https://images.unsplash.com/photo-1518098268026-4e89f1a2cd8e?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
    <div class="content">
        <h3>Tuscany,Italy</h3>
        <p>Tuscany,Italy, is renowned for its rolling hills, historic towns, and world-class wine, offering timeless beauty and charm.</p>
        
    </div>
</div>
<div class="box">
    <img src="https://images.unsplash.com/photo-1652453738946-b2774773adf2?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
    <div class="content">
        <h3>Fuzhou,China</h3>
        <p>Fuzhou, China, is a historic coastal city known for its ancient temples, hot springs, and lush natural scenery.</p>
        
    </div>
</div>
<div class="box">
    <img src="https://images.unsplash.com/photo-1486247496048-cc4ed929f7cc?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
    <div class="content">
        <h3>Louvre Pyramid,France</h3>
        <p>The Louvre Pyramid in Paris is a striking glass structure that serves as the modern entrance to the world-renowned Louvre Museum.</p>
        
    </div>
</div>
<div class="box">
    <img src="https://images.unsplash.com/photo-1473654729523-203e25dfda10?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
    <div class="content">
        <h3>Lagoon,Iceland</h3>
        <p>The Blue Lagoon in Iceland is a geothermal spa famed for its milky-blue waters and soothing, mineral-rich experience in a volcanic landscape.</p>
    </div>
</div>
    </div>
</section>
<!-- gallery section ends -->

<!-- /* review section starts */ -->

<section class="review" id="review">
    <h1 class="heading">
        <span>R</span>
        <span>e</span>
        <span>v</span>
        <span>i</span>
        <span>e</span>
        <span>w</span>
        <span>s</span>
    </h1>

    <div class="review-slider">
        <div class="swiper-wrapper">
            <!-- First review -->
            <div class="swiper-slide">
                <div class="box">
                    <img src="https://randomuser.me/api/portraits/men/1.jpg" alt="John Doe's picture">
                    <h3>John Doe</h3>
                    <p>“I had an incredible experience with this travel agency! The itinerary was well-planned, and the accommodations exceeded my expectations. I can't wait to book my next adventure!”</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            <!-- Second review -->
            <div class="swiper-slide">
                <div class="box">
                    <img src="https://randomuser.me/api/portraits/women/2.jpg" alt="Jane Smith's picture">
                    <h3>Jane Smith</h3>
                    <p>“The tour guides were knowledgeable and friendly, making our journey memorable. The sights were breathtaking, and the local cuisine was a delightful surprise. Highly recommend!”</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            <!-- Third review -->
            <div class="swiper-slide">
                <div class="box">
                    <img src="https://randomuser.me/api/portraits/men/3.jpg" alt="Michael Lee's picture">
                    <h3>Michael Lee</h3>
                    <p>“A fantastic trip! Everything was organized perfectly, from the transportation to the sightseeing. I felt like I was in good hands the entire time.”</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            <!-- Fourth review -->
            <div class="swiper-slide">
                <div class="box">
                    <img src="https://randomuser.me/api/portraits/women/4.jpg" alt="Emily Davis's picture">
                    <h3>Emily Davis</h3>
                    <p>“This travel service provided excellent support from start to finish. They catered to all my needs and ensured I had a smooth travel experience. Will definitely book again!”</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            <!-- Fifth review -->
            <div class="swiper-slide">
                <div class="box">
                    <img src="https://randomuser.me/api/portraits/men/5.jpg" alt="Chris Johnson's picture">
                    <h3>Chris Johnson</h3>
                    <p>“A wonderful experience exploring hidden gems! The tour was well-paced, allowing us to immerse ourselves in the culture. Thank you for an unforgettable trip!”</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            <!-- Sixth review -->
            <div class="swiper-slide">
                <div class="box">
                    <img src="https://randomuser.me/api/portraits/women/6.jpg" alt="Sophia Brown's picture">
                    <h3>Sophia Brown</h3>
                    <p>“I was blown away by the stunning landscapes and rich history. The guides were passionate about their work, which made the tours even more enjoyable.”</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /* review section ends */ -->

<!-- contact section starts -->
<section class="contact" id="contact">

    <h1 class="heading">
      <span>C</span>
      <span>o</span>
      <span>n</span>
      <span>t</span>
      <span>a</span>
      <span>c</span>
      <span>t</span>
    </h1>
  
    <div class="row">
      <div class="image">
        <img src="images/contact.jpg" alt="Contact Us">
      </div>
  
      <form action="contact.php" method="POST">
        <div class="inputBox">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
        </div>
        <div class="inputBox">
            <input type="tel" name="phone_number" placeholder="Your Phone Number" required>
            <input type="text" name="subject" placeholder="Subject" required>
        </div>
        <textarea placeholder="Your Message" name="message" cols="30" rows="10" required></textarea>
        <input type="submit" class="btn" value="Send Message">
    </form>
    
  
  </section>
  <!-- contact section ends -->
 
  <!-- brand section starts -->
<section class="brand">
    <h1 class="heading">
        <span class="highlight">Our</span>
        <span class="highlight">Partners</span>
    </h1>
    <div class="logos">
        <img src="images/b1.jpg" alt="Brand 1">
        <img src="images/b2.jpg" alt="Brand 2">
        <img src="images/b3.jpeg" alt="Brand 3">
        <img src="images/b4.jpg" alt="Brand 4">
        <img src="images/b5.jpg" alt="Brand 5">
        <img src="images/b6.jpg" alt="Brand 6">
        <img src="images/b7.jpg" alt="Brand 7">
        <img src="images/b8.jpeg" alt="Brand 8">
        <img src="images/b9.jpg" alt="Brand 9">
    </div>
</section>
<!-- brand section ends -->


 
   <!-- footer section starts -->
<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>About Us</h3>
            <p>We specialize in creating memorable travel experiences. Whether you're seeking adventure or relaxation, we’re here to help you explore the world and make unforgettable memories.</p>
        </div>
        <div class="box">
            <h3>Branch Locations</h3>
            <a href="#">Bangladesh</a>
            <a href="#">DUBAI</a>
            <a href="#">Japan</a>
            <a href="#">MALAYSIA</a>
        </div>
        <div class="box">
            <h3>Quick Links</h3>
            <a href="#home">Home</a>
            <a href="#book">Book</a>
            <a href="#packages">Packages</a>
            <a href="#services">Services</a>
            <a href="#gallery">Gallery</a>
            <a href="#review">Reviews</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="box">
            <h3>Follow Us</h3>
            <a href="#"><i class="fab fa-facebook-f"></i> Facebook</a>
            <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
            <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
            <a href="#"><i class="fab fa-linkedin"></i> LinkedIn</a>
        </div>
    </div>
    <h1 class="credit">Created by:<span> MAHI, RUHI, ASLIRAF  </span> | All rights reserved!</h1>
</section>
<!-- footer section ends -->









<script src="script.js"></script>

     </body>
     </html>