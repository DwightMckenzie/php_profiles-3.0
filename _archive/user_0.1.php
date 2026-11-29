<?php
    declare(strict_types=1);
    
    // page info
    $pg_title = 'User Page';
    $pg_class = 'user';
    $pg_desc = 'Here is were sub user profile';
    $pg_keywords = 'user, profile';
    // $jumbotronText = 'Welcome there';

    // required
    require_once "classes/Config.php";
    require_once "includes/header.php";
    require_once "classes/User.php";
    require_once "classes/Session.php";
	
    // is the user logged in
	// Session::userLoggedIn(Session::get('userLoggedIn'));
	
	Session::startSession();
    
    $sessionStatus = Session::sessionStatus();
    
    if($sessionStatus == 'false') {

        header('Location: ');

    }


    // var_dump($sessionStatus);

	
	// get user array
    $user = User::userVariables($conn, Session::get('userLoggedIn'));
	
    // $user = User::userVariables($conn, 'johnnydoe');
    // $user = User::userVariables($conn, $userName);

	// var_dump($user);


    
?>

<div class="container">
    <div class="row">

        <!-- Left: Avatar and identity -->
        <div class="col-md-2 col-left">

            <div class="row">
                
                <div class="col-md-12">
                    
                    <div class="avatar">
                        <svg viewBox="0 0 145 145" xmlns="http://www.w3.org/2000/svg">
                            <!-- suit -->
                            <path d="M18 145 L24 108 Q40 96 72 96 Q104 96 120 108 L127 145 Z" fill="#2d3154"/>
                            <!-- shirt -->
                            <path d="M60 96 L72 124 L84 96 Z" fill="#f4f4f4"/>
                            <!-- tie -->
                            <path d="M68 104 L76 104 L79 136 L72 142 L65 136 Z" fill="#f2445c"/>
                            <!-- neck -->
                            <rect x="62" y="84" width="20" height="14" fill="#f2a27e"/>
                            <!-- face -->
                            <ellipse cx="72" cy="58" rx="28" ry="32" fill="#f7a17c"/>
                            <path d="M72 26 L72 90 Q56 88 46 74 Q44 50 50 36 Q60 30 72 26 Z" fill="#f08a64" opacity="0.5"/>
                            <!-- hair -->
                            <path d="M44 52 Q42 26 60 20 Q74 14 88 22 Q102 30 100 52 Q96 38 84 36 Q70 40 56 36 Q48 40 44 52 Z" fill="#2b2b2b"/>
                            <path d="M60 22 Q66 12 76 16 Q72 22 66 26 Z" fill="#2b2b2b"/>
                            <!-- glasses -->
                            <rect x="50" y="52" width="19" height="13" rx="3" fill="none" stroke="#1e1e1e" stroke-width="2.5"/>
                            <rect x="75" y="52" width="19" height="13" rx="3" fill="none" stroke="#1e1e1e" stroke-width="2.5"/>
                            <line x1="69" y1="57" x2="75" y2="57" stroke="#1e1e1e" stroke-width="2.5"/>
                            <!-- eyes -->
                            <circle cx="59" cy="58" r="2.2" fill="#1e1e1e"/>
                            <circle cx="84" cy="58" r="2.2" fill="#1e1e1e"/>
                        </svg>
                    </div>

                    <div class="profile-name"><?php echo $user['username']; ?></div>
                    <div class="profile-email"><?php echo $user['email']; ?></div>
                
                </div>

            </div>
            
            <div class="row">
                <div class="col-md-12">
                    
                    <a href="logout.php" class="btn btn-sm btn-primary">Logout</a>
                
                </div>
            </div>

        </div>

        <!-- Middle: Profile settings form -->
        <div class="col-md-6 col-middle">
            <h2 class="section-title">Profile Settings</h2>

            <form action="#" method="post" onsubmit="return false;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="firstName">First Name</label>
                            <input type="text" class="form-control" id="firstName" name="firstname" placeholder="First Name">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="lastName">Last Name</label>
                            <input type="text" class="form-control" id="lastName" name="lastname" placeholder="Last Name">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="userName">Username</label>
                            <input type="text" class="form-control" id="userName" name="username" placeholder="Userame">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                        </div>
                    </div>
                </div>

                <!-- <div class="form-group">
                    <label for="mobile">Mobile Number</label>
                    <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="enter phone number">
                </div>

                <div class="form-group">
                    <label for="address1">Address Line 1</label>
                    <input type="text" class="form-control" id="address1" name="address1" placeholder="enter address line 1">
                </div>

                <div class="form-group">
                    <label for="address2">Address Line 2</label>
                    <input type="text" class="form-control" id="address2" name="address2" placeholder="enter address line 2">
                </div>

                <div class="form-group">
                    <label for="postcode">Postcode</label>
                    <input type="text" class="form-control" id="postcode" name="postcode" placeholder="enter address line 2">
                </div>

                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" class="form-control" id="state" name="state" placeholder="enter address line 2">
                </div>

                <div class="form-group">
                    <label for="area">Area</label>
                    <input type="text" class="form-control" id="area" name="area" placeholder="enter address line 2">
                </div>

                <div class="form-group">
                    <label for="email">Email ID</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="enter email id">
                </div>

                <div class="form-group">
                    <label for="education">Education</label>
                    <input type="text" class="form-control" id="education" name="education" placeholder="education">
                </div> -->

                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                    </div>
                </div>

            </form>
        </div>

        <!-- Right: Experience -->
        <div class="col-md-4 col-right">
            <!-- <div class="exp-header">
                <span>Edit Experience</span>
                <button type="button" class="btn btn-default btn-exp">Experience</button>
            </div>

            <form class="exp-form" action="#" method="post" onsubmit="return false;">
                <div class="form-group" style="max-width: 321px;">
                <label for="expDesigning">Experience in Designing</label>
                <input type="text" class="form-control" id="expDesigning" name="expDesigning" placeholder="experience">
                </div>

                <div class="form-group" style="max-width: 321px;">
                <label for="additionalDetails">Additional Details</label>
                <input type="text" class="form-control" id="additionalDetails" name="additionalDetails" placeholder="additional details">
                </div>
            </form> -->
        </div>

    </div>
</div>

<!--
<div class="container">

    <div class="row">
        <div class="col-md-12">
            <header id="header">
                <div class="slider">
                    <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                        <!-- Wrapper for slides --
                        <div class="carousel-inner" role="listbox">
                            <div class="item active">
                                <img src="https://placehold.co/1200x400">
                            </div>
                            <div class="item">
                                <img src="https://placehold.co/1200x400">
                                <!-- <img src="http://placehold.it/1200x400/20BFA9/ffffff&text=CLEAN %26 SMART"> --
                            </div>
                        </div>
                        <!-- Controls --
                        <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
                            <span class="fa fa-angle-left" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
                            <span class="fa fa-angle-right" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div><!--slider--
                <nav class="navbar navbar-default">
                    <!-- Brand and toggle get grouped for better mobile display --
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainNav">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="#"><img class="img-responsive" src="https://placehold.co/160x160"></a>
                        <span class="site-name"><b><php echo $user['username']; ?></b></span>
                        <!-- <span class="site-description">worpress theme developer</span> -->
                        <!-- <button type="button" class="btn btn-default btn-xs" id="logout"><a href="logout.php">Log Out</a></button> -->
                        <!-- <button type="button" class="btn btn-default btn-xs"><a href="user_admin.php">User Admin</a></button> --
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling --
                    <div class="collapse navbar-collapse" id="mainNav" >
                        <ul class="nav main-menu navbar-nav">
                            <!-- <li><a href="#"><i class="fa fa-home"></i> HOME</a></li> --
                            <li><a href="#">Link</a></li>
                            <li><a href="#">Link</a></li>
                            
                        </ul>
                        <ul class="nav  navbar-nav navbar-right">
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                            <li style="display:<php echo $toggleLogout; ?>;">
                                <a href="logout.php">Log Out</a>
                            </li>
                        </ul>
                    </div><!-- /.navbar-collapse --
                
                </nav>
            </header><!--/#HEADER--
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <b id="">First Name: <i><?php echo $user["firstname"]; ?></i></b><br>
            <b id="">Last Name: <i><?php echo $user["lastname"]; ?></i></b><br>
            <b id="">Email: <i><?php echo $user["email"]; ?></i></b><br>
            <!-- <b id="">Username: <i><php echo $username; ?></i></b><br> -->
            <!-- <b id="">Password: <i><php echo $user_password; ?></i></b> --
        </div>
    </div>

</div><!-- end .container -->

<?php require_once 'includes/footer.php'; ?>
<script type="text/javascript" src="assets/js/editUser.js"></script>
