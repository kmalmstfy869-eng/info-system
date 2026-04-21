<style>
    body {
        background: linear-gradient(135deg, #667eea, #764ba2);
        min-height: 100vh;
    }

    main {
        background: rgba(255, 255, 255, 0.9);
        padding: 30px;
        border-radius: 15px;
        margin-top: 50px;
    }
</style>

<br>
<br>
<br>
<br>

<main class="mb-4">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <h3 class="text-center">Register</h3>

                <form action="index.php?page=ControlRegister" method="POST" >

                    <div class="form-floating">
                        <input class="form-control" type="text" name="name"  value="<?=$_SESSION["data"]["name"]??""?>" placeholder="Name" >
                        <label>Name</label>
                    </div>

                    <div class="form-floating mt-3">
                        <input class="form-control" type="email" name="email"  value="<?=$_SESSION["data"]["email"]??""?>" placeholder="Email" >
                        <label>Email</label>
                    </div>

                    <div class="form-floating mt-3">
                        <input class="form-control" type="password" name="pass" value="<?=$_SESSION["data"]["pass"]??""?>" placeholder="Password" >
                        <label>Password</label>
                    </div>

                    <div class="form-floating mt-3">
                        <input class="form-control" type="password"  name="conpass" value="<?=$_SESSION["data"]["conpass"]??""?>" placeholder="Confirm Password" >
                        <label>Confirm Password</label>
                    </div>

                    <button class="btn btn-primary w-100 mt-3">Register</button>

                </form>

                <p class="text-center mt-3">
                    Already have an account?
                    <a href="index.php?page=login">Login</a>
                </p>

            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>