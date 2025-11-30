document.addEventListener("DOMContentLoaded", function () {
  const lookupButton = document.getElementById("lookup");
  const countryInput = document.getElementById("country");
  const resultDiv = document.getElementById("result");
  const lookupCities = document.getElementById("lookup-cities");

  lookupButton.addEventListener("click", function () {
    const country = countryInput.value.trim();

    const url = `world.php?country=${encodeURIComponent(country)}`;

    fetch(url)
      .then((response) => response.text())
      .then((data) => {
        resultDiv.innerHTML = data;
      })
      .catch((error) => {
        console.error("Error fetching data:", error);
      });
  });

  countryInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
      lookupButton.click();
    }
  });

  lookupCities.addEventListener("click", function () {
    const country = countryInput.value.trim();

    const url = `world.php?country=${encodeURIComponent(
      country
    )}&lookup=cities`;

    fetch(url)
      .then((response) => response.text())
      .then((data) => {
        resultDiv.innerHTML = data;
      })
      .catch((error) => {
        console.error("Error fetching data:", error);
      });
  });
});
