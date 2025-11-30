<?php
$host = 'localhost';
$username = 'lab5_user';
$password = 'password123';
$dbname = 'world';

$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

//Get the country parameter from the GET request
$country = isset($_GET["country"]) ? $_GET["country"] :"";
$lookup = isset($_GET["lookup"]) ? $_GET["lookup"] :"";

//Check if it is looking up cities or countries
if($lookup === 'cities'){
  //SQL JOIN to get cities for specified country

  //Use exact match for the cities
  $stmt = $conn->prepare("SELECT cities.name, cities.district, cities.population FROM cities JOIN countries ON cities.country_code = countries.code WHERE countries.name LIKE :country");
  $stmt->execute(['country' => $country]);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

  //If there is no exact match, a partial match is done
  if(empty($results)){
  $stmt = $conn->prepare("SELECT cities.name, cities.district, cities.population FROM cities JOIN countries ON cities.country_code = countries.code WHERE countries.name LIKE :country");
  $stmt->execute(['country' => "%$country%"]);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  ?>
  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>District</th>
        <th>Population</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($results as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= htmlspecialchars($row['district']); ?></td>
        <td><?= htmlspecialchars($row['population']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php
}else{
  //Lookup countries
  //SQL to find specific countries
  $stmt = $conn->prepare("SELECT * FROM countries WHERE name LIKE :country");
  $stmt->execute(['country' => "%$country%"]);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>
  <table>
    <thead>
      <tr>
        <th>Country Name</th>
        <th>Continent</th>
        <th>Independence</th>
        <th>Head of State</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($results as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= htmlspecialchars($row['continent']); ?></td>
        <td><?= htmlspecialchars($row['independence_year']); ?></td>
        <td><?= htmlspecialchars($row['head_of_state']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php
}
?>
