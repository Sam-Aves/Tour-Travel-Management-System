let videoBtn = document.querySelectorAll('.vid-btn');
let videoSlider = document.querySelector('#video-slider');
let currentIndex = 0;
let totalVideos = videoBtn.length;

// Function to switch videos
function playNextVideo() {
    // Remove the 'active' class from the currently active button
    document.querySelector('.controls .active').classList.remove('active');

    // Get the current button and video source
    let currentBtn = videoBtn[currentIndex];
    currentBtn.classList.add('active'); // Add the 'active' class to the new button
    let src = currentBtn.getAttribute('data-src');
    
    // Set the new source to the video player and play
    videoSlider.src = src;
    videoSlider.play();
    
    // Move to the next video, and loop back to the first if we reach the end
    currentIndex = (currentIndex + 1) % totalVideos;
}

// Start autoplay by switching videos every 5 seconds (5000ms)
setInterval(playNextVideo, 5000);



// // Listen for changes in the dropdown menu
// document.getElementById('filterDestination').addEventListener('change', function () {
//     // Get the selected destination
//     let selectedDestination = this.value;

//     // Redirect based on the selected value
//     if (selectedDestination !== 'none') {
//         // Navigate to the corresponding HTML page
//         window.location.href = `${selectedDestination}.html`;
//     }
// });

