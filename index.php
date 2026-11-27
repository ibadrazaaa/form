    <?php
    $allow_genders = ['male','female','other'];
    $today = new DateTime;
    $showEmailHelp = true;
    $registrationsuccess = false;
    $error = false;

    $firstempty = false;
    $firstlen = false;
    $firstvalid = false;

    $lastempty = false;
    $lastlen = false;
    $lastvalid = false;

    $emptyemail = false;
    $validemail = false;

    $emptyphone = false;
    $invalidphone = false;

    $emptygender = false;
    $invalidgender = false;

    $emptydob = false;
    $invaliddob = false;

    $emptypass = false;
    $invalidlenpass = false;
    $lowercasepass = false;
    $uppercasepass = false;
    $specialcharacterpass = false;

    $emptyconfrmpass = false;
    $invalidconfrmpass = false;

    $emptyaddress = false;
    $invalidlenaddress = false;
    $invalidaddress = false;

    $invalidlentextarea = false;



    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $dob = trim($_POST['dob'] ?? '');
        $pass = trim($_POST['pass'] ?? '');
        $confrmpass = trim($_POST['confrmpass'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $textarea = trim($_POST['textarea'] ?? '');

        $BirthDate = null;
        if($dob !== ''){
            $BirthDate = DateTime::createFromFormat('Y-m-d' , $dob);
        }


        if(empty($firstname)){
            $firstempty = true;
            $error = true;
        }

        if(strlen($firstname) < 2 || strlen($firstname) > 30){
            $firstlen = true;
            $error = true;
        }

        if(!preg_match("/^[a-zA-Z\s]+$/", $firstname)){
            $firstvalid = true;
            $error = true;
        }

        if(empty($lastname)){
            $lastempty = true;
            $error = true;
        }

        if(strlen($lastname) < 2 || strlen($lastname) > 30){
            $lastlen = true;
            $error = true;
        }

        if(!preg_match("/^[a-zA-Z\s]+$/", $lastname)){
            $lastvalid = true;
            $error = true;
        }

        if(empty($email)){
            $showEmailHelp = false;
            $emptyemail = true;
            $error = true;
        }

        if((!filter_var($email, FILTER_VALIDATE_EMAIL))){
            $showEmailHelp = false;
            $validemail = true;
            $error = true;
        }

        if(empty($phone)){
            $emptyphone = true;
            $error = true;
        }

        if(!preg_match('/^[0-9]{11}$/', $phone)){
            $invalidphone = true;
            $error = true;
        }

        if(empty($gender)){
            $emptygender = true;
            $error = true;
        }

        if(!in_array($gender, $allow_genders)){
            $invalidgender = true;
            $error = true;
        }

        if(empty($dob)){
            $emptydob = true;
            $error = true;
        }

        if($BirthDate !== null){
            if($BirthDate > $today || $today->diff($BirthDate)->y < 18){
            $invaliddob = true;
            $error = true;
        }
        }

        if(empty($pass)){
            $emptypass = true;
            $error = true;
        }


        if(strlen($pass) < 8){
            $invalidlenpass = true;
            $error = true;
        }

        if(!preg_match("/(?=.*[a-z])/", $pass)){
            $lowercasepass = true;
            $error = true;
        }


        if(!preg_match("/(?=.*[A-Z])/", $pass)){
            $uppercasepass = true;
            $error = true;
        }

        if(!preg_match("/(?=.*[\d\W_])/", $pass)){
        $specialcharacterpass = true;
        $error = true;
        }

        if(empty($confrmpass)){
        $emptyconfrmpass = true;
        $error = true;
        }

        if($pass !== $confrmpass){
            $invalidconfrmpass = true;
            $error = true;
        }

        if(empty($address)){
        $emptyaddress = true;
        $error = true;
        }

        if(strlen($address) < 5 || strlen($address) > 100){
            $invalidlenaddress = true;
            $error = true;
        }

        if(!preg_match("~^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9\s,.'\-#/]{5,150}$~", $address)){
            $invalidaddress = true;
            $error = true;
        }

        if(strlen($textarea) > 300){
            // echo "Maximum 300 characters allowed.";
            $invalidlentextarea = true;
            $error = true;
        }

        if($error === false) {
            $registrationsuccess = true;

        }

    }


    ?>


    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Bootstrap 5 Starter Template</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body >
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand text-warning" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
         aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
            </li>
            <li class="nav-item">
            <a class="nav-link " aria-current="page" href="#">About</a>
            </li>
            <li class="nav-item">
            <a class="nav-link " aria-current="page" href="#">Contact Us</a>
            </li>
        </ul>
        <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
            <button class="btn btn-outline-warning" type="submit">Search</button>
        </form>
        </div>
    </div>
    </nav>
    <?php if ($registrationsuccess == true){

    echo '<div class="container mt-4">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Registration Successful!</strong> Welcome '. $_POST['firstname'] . ' '. $_POST['lastname'] .' Your form has been submitted!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>';
    }
    ?>


    <div class="container my-5">
        <h3>Registration Form</h3>

        <form action="/validations/index.php" method="post" class="row g-3">

            <div class="col-md-6">
                <label for="firstname" class="form-label">First name</label>
                <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter Your Name    "
                 value="<?php if($error === true){
                    echo htmlspecialchars($_POST['firstname'] ?? '');
                 } ?>">
                <?php
                
                if($firstempty == true){
                    echo ' <div class="form-text text-danger">First Name cannot be empty</div> ';
                }
                elseif($firstlen == true){
                    echo ' <div class="form-text text-danger">First name must be between 2 and 30 characters.</div> ';
                }
                elseif($firstvalid == true){
                    echo ' <div class="form-text text-danger">Please enter a valid first name (letters only).</div> ';
                }

                ?>
            </div>

            <div class="col-md-6">
                <label for="lastname" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Last name" aria-label="Last name" value="<?php if($error === true){echo htmlspecialchars($_POST['lastname'] ?? '');} ?>" >
                <?php
                
                if($lastempty == true){
                    echo ' <div class="form-text text-danger">Last Name cannot be empty</div> ';
                }
                elseif($lastlen == true){
                    echo ' <div class="form-text text-danger">Last name must be between 2 and 50 characters.</div> ';
                }
                elseif($lastvalid == true){
                    echo ' <div class="form-text text-danger">Please enter a valid last name (letters only).</div> ';
                }

                ?>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" value="<?php if($error === true){echo htmlspecialchars($_POST['email'] ?? '');} ?>">
                <?php
                
                if($showEmailHelp == true){
                    echo '<div id="emailHelp" class="form-text">We will never share your email with anyone else.</div>';
                }
                    elseif($emptyemail == true){
                        echo ' <div class="form-text text-danger">Email cannot be empty</div> ';         
                }
                elseif($validemail == true){
                    echo ' <div class="form-text text-danger">Enter a valid email </div> ';
                }

                ?>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control" id="phone" name="phone" aria-describedby="phoneHelp" placeholder="03XXXXXXXXX" value="<?php if($error === true){echo htmlspecialchars($_POST['phone'] ?? '');} ?>" >

                <?php
                
                if($emptyphone == true){
                    echo ' <div class="form-text text-danger">Confirm your number</div> ';
                }
                elseif($invalidphone == true){
                    echo ' <div class="form-text text-danger">Invalid phone number</div> ';
                }

                ?>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Gender</label>

                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" name="gender" value="male" <?php if ($error && ($_POST['gender'] ?? '') === 'male') {echo 'checked';} ?>>
                    <label class="form-check-label" for="male">Male</label>                   
                </div>

                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" name="gender" value="female" <?php if ($error && ($_POST['gender'] ?? '') === 'female') {echo 'checked'; }?>>
                    <label class="form-check-label" for="female">Female</label>
                </div>

                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" name="gender" value="other" <?php if($error && ($_POST['gender'] ?? '') === 'other'){echo 'checked';} ?>>
                    <label class="form-check-label" for="other">Other</label>
                </div>
                <?php
                    
                    if($emptygender == true){
                    echo ' <div class="form-text text-danger">Select your gender!</div> ';
                    }
                    elseif($invalidgender == true){
                    echo ' <div class="form-text text-danger">Invalid gender!</div> ';

                    }

                    ?>
            </div>

            <div class="mb-3">
                <label for="dob" class="form-label">Date of Birth</label>
                <input type="date" class="form-control" name="dob" id="dob" value="<?php if($error === true){echo htmlspecialchars($_POST['dob'] ?? '');} ?>">
                <?php
                    
                    if($emptydob == true){
                    echo ' <div class="form-text text-danger">Select your DOB</div> ';
                    }
                    elseif($invaliddob == true){
                    echo ' <div class="form-text text-danger">User should not be under 18</div> ';

                    }

                    ?>
            </div>

            <div class="mb-3">
                <label for="pass" class="form-label">Password</label>
                <input type="password" class="form-control" id="pass" name="pass" placeholder="Enter password"  >
                <div class="form-text">One capital letter, one small letter and one number or special charater require.  <strong>(Minimum length 8)  </strong></div>
                <?php
                    
                    if($emptypass == true){
                    echo ' <div class="form-text text-danger">Creat your password</div> ';
                    }
                    elseif($invalidlenpass == true){
                    echo ' <div class="form-text text-danger">Password must be at least 8 characters long.</div> ';
                    }
                    elseif($uppercasepass == true){
                    echo ' <div class="form-text text-danger"> Add at least one capital letter</div> ';
                    }
                    elseif($lowercasepass == true){
                    echo ' <div class="form-text text-danger">Add at least one small letter</div> ';
                    }
                    elseif($specialcharacterpass == true){
                    echo ' <div class="form-text text-danger">Add at least one special letter</div> ';
                    }

                    ?>
            </div>

            <div class="mb-3">
                <label for="confrmpass" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confrmpass" name="confrmpass" placeholder="Re-enter password" >
                <?php
                
                if($emptyconfrmpass == true){
                    echo ' <div class="form-text text-danger">Confirm your password</div> ';
                    }

                    elseif($invalidconfrmpass == true){
                    echo ' <div class="form-text text-danger">Oops! Your passwords do not match. Enter carefully!</div> ';
                    }

                ?>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address"    name="address" placeholder="Enter Your Address" value="<?php if($error === true){echo htmlspecialchars($_POST['address'] ?? '');} ?>">
                <?php
                
                if($emptyaddress == true){
                    echo ' <div class="form-text text-danger">Confirm your address</div> ';
                    }

                    elseif($invalidlenaddress == true){
                    echo ' <div class="form-text text-danger">Address must be between 5 and 100 characters</div> ';
                    }

                    elseif($invalidaddress == true){
                    echo ' <div class="form-text text-danger">Enter valid addrres</div> ';
                    }

                ?>
            </div>

            <div class="mb-3">
                <label for="textarea" class="form-label">About Yourself</label>
                <textarea name="textarea" id="textarea" class="form-control"><?php if($error === true){echo htmlspecialchars($_POST['textarea'] ?? '');} ?></textarea>
                <div id="emailHelp" class="form-text"><strong> Completely Optional! </strong></div>
                <?php
                
                if($invalidlentextarea == true){
                    echo ' <div class="form-text text-danger">Maximum 300 character allowed!</div> ';
                    }

                ?>
            </div>

            <button type="submit" class="btn btn-dark btn-outline-warning">Register</button>

        </form>
    </div>

        <footer class="text-center py-3 bg-dark text-warning">
             <p class="mb-0">Created by Ibad &copy; 2026</p>
        </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>