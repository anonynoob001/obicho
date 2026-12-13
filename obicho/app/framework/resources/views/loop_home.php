<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript">
    function myFunction() {
  // Your code to be executed every 15 minutes goes here
  console.log("Executing myFunction every 15 minutes");

  // Make a GET request using $.ajax
  $.ajax({
    url: '/api/game/check', // Replace with your API endpoint
    method: 'GET',
    dataType: 'json',
    success: function(response) {
      // Handle the successful response here
      console.log('Success:', response);
    },
    error: function(error) {
      // Handle errors here
      console.error('Error:', error);
    }
  });
}

// Set up the initial call
myFunction();

// Set up the interval to call the function every 15 minutes (15 * 60 * 1000 milliseconds)
setInterval(myFunction, 27 * 60 * 1000);

</script>