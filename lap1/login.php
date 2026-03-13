<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h1>login</h1>
<form action="done.php" method="post">
  
  <input type="text" name="fname" placeholder="First Name">
  <input type="text" name="lname" placeholder="Last Name">

  <textarea name="address" placeholder="Address"></textarea>
  <section>
  <label for="email">country</label>
  <select name="country" id="country">
      <option value="egypt">Egypt</option>
      <option value="ksa">KSA</option>
      <option value="uk">UK</option>
      <option value="canada">Canada</option>
      <option value="australia">Australia</option>
      <option value="newzealand">New Zealand</option>
  </select>
  </section>

  <input type="radio" name="gender" value="male">Male
  <input type="radio" name="gender" value="female">Female
  <input type="text" name="username" placeholder="Username">
  <input type="password" name="password" placeholder="Password">
  <input type="text" name="department" placeholder="Department">
  

  <button type="submit">login</button>
</form>

</body>
</html>