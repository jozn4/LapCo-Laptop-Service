<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

<form action="loginaction.php" method="post">
  <section class="vh-100">
    <div class="container py-5 h-100">
      <div class="row d-flex align-items-center justify-content-center h-100">
        <div class="col-md-8 col-lg-7 col-xl-6">
          <img src="draw2.webp" class="img-fluid" alt="Phone image">
        </div>
        <div class="col-md-7 col-lg-5 col-xl-5 offset-xl-1">

          <h2 align="center">LOGIN</h2>
         
          <br>

          <!-- Username input -->
          <div class="form-outline mb-4">
            <input type="text" class="form-control form-control-lg" name="username" placeholder="Username"/>
          </div>

          <!-- Password input -->
          <div class="form-outline mb-4">
            <input type="password" class="form-control form-control-lg" name="password" placeholder="Password" />
          </div>

          <div class="d-flex justify-content-around align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
              <label class="form-check-label" for="form1Example3"> Remember me </label>
            </div>
          </div>

          <!-- Submit button -->
          <button type="submit" class="btn btn-primary btn-lg btn-block" name="submit">Login</button>
<br>
 <br>
      
        </div>
      </div>
    </div>
  </section>
</form>
