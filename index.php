<?php
include("inc/database.php");
include("inc/form.php");




include("inc/select.php");
include("inc/db_close.php");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>


     
    
        <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center background">
            <div class="col-md-5 p-lg-5 mx-auto ">
                <img class="my-image" src="images/prize.jpg" alt="prize drawing">
                <h1 class="display-4 fw-normal mt-2">Win With Us!</h1>
                <p class="lead fw-normal">Time remaining for registeration</p>
                <h3 id="count-down"></h3>
                <p class="lead fw-normal">Get free subscription for HTB</p>
                
                <div class="container">
                    <h3>To Participate Follow The Rules</h3>
                    <ul class="list-group mt-3 list-group-flush">
                        <li class="list-group-item">Follow on Facebook</li>
                        <li class="list-group-item">Follow on twitter</li>
                        <li class="list-group-item">Follow on Instagram</li>
                        <li class="list-group-item">Subscribe My Youtube Channel</li>
                        <li class="list-group-item">Leave Comment On The Last Video</li>
                    </ul>
                </div>
            </div>
            
        

        


        <div id="myForm" class="position-relative text-center ">
            <div class="col-md-5 p-lg-5 mx-auto my-5">
                <form action="<?php $_SERVER["PHP_SELF"];?>" method="POST">
                    <h3>Please Enter Your Info</h3>
                    <div class="mb-3">
                        <label for="first" class="form-label">First Name</label>
                        <input name="firstName" type="text" value=" <?php echo trim($firstName);?>" class="form-control" id="first">
                        <div class="form-text error"><?php echo $errors["firstNameError"];?></div>
                    </div>
                    <div class="mb-3">
                        <label for="last" class="form-label">Last Name</label>
                        <input name="lastName" type="text" value=" <?php echo trim($lastName);?>" class="form-control" id="last">
                        <div class="form-text error"><?php echo $errors["lastNameError"];?></div>
                    </div>
                    <div class="mb-3">
                        <label for="mail" class="form-label">Email address</label>
                        <input name="email" type="text" value=" <?php echo trim($email);?>" class="form-control" id="mail">
                        <div class="form-text error"><?php echo $errors["emailError"];?></div>
                    </div>
                    
                    <button name="submit" type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>


        
    </div>
    

    
    <div class="loader-con">
        <div id="loader">
            <canvas id="circularLoader" width="200" height="200"></canvas>
        </div>
    </div>



    <!-- Button trigger modal -->
    <div class="d-grid gap-2 col-6 mx-auto my-5">
        <button type="button" id="win" class="btn btn-primary">
        Shuffle And Win!
        </button>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalLabel">The Winner!</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <?php foreach ($users as $user) :?>
                <h1 class="display-3 text-center modal-title"><?php echo htmlspecialchars($user["firstName"]). " ". htmlspecialchars($user["lastName"]);?></h1>
            <?php endforeach;?>
        </div>
        
        </div>
    </div>
    </div>













    
        
    
    
        
                  
    <script src="js/bootstrap.bundle.min.js" ></script>
    <!-- <script src="js/loader.js"></script> -->
    <script src="js/script.js"></script>
</body>
</html>



