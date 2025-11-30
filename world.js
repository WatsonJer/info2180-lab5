document.addEventListener("DOMContentLoaded", function () {
  //references to buttons and input fields
  const lookupButton = document.getElementById("lookup");
  const countryInput = document.getElementById("country");
  const resultDiv = document.getElementById("result");
  const lookupCities = document.getElementById("lookup-cities");

  //Add click event listener to the lookup country button
  lookupButton.addEventListener("click", function () {
    //Get the country name from the input field
    const country = countryInput.value.trim();

    //Create the URL with the country parameter
    const url = `world.php?country=${encodeURIComponent(country)}`;

    //AJAX request using fetch
    fetch(url)
      .then((response) => response.text())
      .then((data) => {
        //Display the results in the result div
        resultDiv.innerHTML = data;
      })
      .catch((error) => {
        console.error("Error fetching data:", error);
      });
  });

  //Allow enter key to trigger country lookup(for convenience)
  countryInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
      lookupButton.click();
    }
  });

  //Add click event listener to the lookup cities button
  lookupCities.addEventListener("click", function () {
    //Get the country from the input field
    const country = countryInput.value.trim();

    //Create the URL with the country parameter and lookup=cities
    const url = `world.php?country=${encodeURIComponent(
      country
    )}&lookup=cities`;

    //AJAX request using fetch
    fetch(url)
      .then((response) => response.text())
      .then((data) => {
        //Display the results in the result div
        resultDiv.innerHTML = data;
      })
      .catch((error) => {
        console.error("Error fetching data:", error);
      });
  });
});
