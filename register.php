<?php include("stationary header.html")
?>

<body>
<div class="register">
<form action="connect.php" method="POST"><br><br>
<label for="username">username</label>
<input type="text" size="30" placeholder="Enter your name" name="n"/><br /><br >
<label for="age">age</label>
<input type="number" size="10" name="a"/><br><br>
<label for="dob">dob</label>
<input type="date" name="d"/><br><br>
<label for="gender">gender</label>
<input type="radio" value="male" name="g">Male
<input type="radio" value="female" name="g">Female<br><br>
<label for="email">email</label>
<input type="email" size="30" name="e" /><br><br>
<label for="password">password</label>
<input type="password" maxlength="8" min="4" name="p" /><br><br>
<label for="types of stationary">Types pf stationary</label>
<select name="s">
<option value="ink pen">ink pen</option>
<option value="ball point pen">ball point pen</option>
<option value="pencil">pencil</option>
<option value="scale">scale</option>
<option value="eraser">eraser</option>
</select><br><br>
<input type="submit" value="ORDER NOW">
<input type="reset" value="CANCEL">
</form>
</div>
</body>
<?php include("stationary footer.html")
?>
