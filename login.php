<style>
form {
  margin:0 auto;
  width:300px
}
input {
  margin-bottom:3px;
  padding:10px;
  width: 100%;
  border:1px solid #CCC
}
button {
  padding:10px
}
label {
  cursor:pointer
}
#form-switch {
  display:none
}
#register-form {
  display:none
}
#form-switch:checked~#register-form {
  display:block
}
#form-switch:checked~#login-form {
  display:none
}
</style>
<section class="py-5">
    <div class="container">
        <div class="card rounded-0">
            <div class="card-body">
				<input type='checkbox' id='form-switch'>
               <form id='login-form' action="logincheck.php" method='post'>
				  <input type="text" placeholder="Username" name="uname" required>
				  <input type="password" placeholder="Password" name="pass" required>
				  <input  type='submit' value="Login">
				  <label for='form-switch'><span>New Member ? Register..</span></label>
				</form>
				<form id='register-form' action="reg.php" method='post'>
				  <input type="text" placeholder="Full name" name="fname" required>
				  <input type="email" placeholder="Email" name="email"  required>
				   <input type="mobile" placeholder="Enter Mobile Number" name="mobile" required>
				   <textarea rows="4" cols="50" placeholder="Address..." name="address"></textarea>
				  <input type="text" placeholder="Username" name="uname" required>
				  <input type="password" placeholder="Password"  name="pass" required>
				 
				  <input type='submit' value="Register">
				  <label for='form-switch'>Already Member ? Sign In Now..</label>
				</form>
            </div>
        </div>
    </div>
</section>