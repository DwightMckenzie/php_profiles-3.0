<?php
    declare(strict_types=1);
    
    // page info
    $pg_title = 'Admin Page';
    $pg_class = 'admin';
    $pg_desc = 'Here is were sub admin profile';
    $pg_keywords = 'admin, profile';
    // $jumbotronText = 'Welcome there';

    // required
    require_once "classes/Config.php";
    require_once "includes/header.php";
    require_once "classes/User.php";
    require_once "classes/Session.php";

    // is the user logged in
    Session::startSession();

    // Already logged in? Send them to their area.
    if (Session::isLoggedIn()) {
        $dest = Session::get('role') === 'admin' ? 'admin.php' : 'user.php';
        header("Location: $dest");
        exit;
    }



    // Session::startSession();

    // $sessionStatus = Session::get('userLoggedIn');
    

    // $sessionStatus = Session::sessionStatus();



    



    // var_dump($sessionStatus);

    // if($sessionStatus == 'false') {
    //     // get user array
    //     // $user = User::userVariables($conn, Session::get('userLoggedIn'));

    //     echo 'here';

    // } else {
    //     echo 'not here';
    //     //header("Location: confirmation.php?action=not-logged-in");
    // }

	// var_dump($user);

    // require_once 'includes/nav.php';

?>


<!-- User infomration -->
<div class="container user-information">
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
            <h2 class="section-title">User Information:</h2>
            <div class="row">
                <div class="col-md-4">
                    <strong>First Name:</strong>
                    <div><?php echo $user['firstname']; ?></div>
                </div>
                <div class="col-md-4">
                    <strong>Last Name:</strong>
                    <div><?php echo $user['lastname']; ?></div>
                </div>
                <div class="col-md-4">
                    <strong>Email:</strong>
                    <div><?php echo $user['email']; ?></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <strong>Userame:</strong>
                    <div><?php echo $user['username']; ?></div>
                </div>
                <div class="col-md-4">
                    <strong>User Role:</strong>
                    <div><?php echo $user['user_role']; ?></div>
                </div>
                <div class="col-md-4">
                    <strong>Entry Date</strong>
                    <div><?php echo $user['entry_date']; ?></div>
                </div>
            </div>

            <!-- 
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
                </div> --
            -->

            <div class="row">
                <div class="col-md-12">
                    <button type="button" class="btn btn-sm btn-primary" data-role="editAdmin">Edit</button>
                </div>
            </div>

            <!-- </form> -->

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

<!-- SECTION: All Users list -->
<div class="container user-list">
    <div>
        <h2>Profiles</h2>
        <button type="button" class="btn btn-default btn-xs" data-role="addProf">Add Profile</button>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Edit</th>
                </tr>
            </thead>
        <?php
            $sql = "SELECT * FROM users WHERE id";
            $stmt = $conn->query($sql);
        ?>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                    <?php
                        echo '<tr id="' . $row['id'] . '">';
                            echo '<td data-target="proffirstname">' . $row['firstname'] . '</td>';
                            echo '<td data-target="proflastname">' . $row['lastname'] . '</td>';
                            echo '<td data-target="profemail">' . $row['email'] . '</td>';
                            echo '<td data-target="profusername">' . $row['username'] . '</td>';
                            echo '<td data-target="profpassword">' . $row['user_role'] . '</td>';
                            echo '<td><button type="button" class="btn btn-default btn-xs edit" data-role="editProf">Edit</button></td>';
                        echo '</tr>';
                    ?>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div><!-- end .container -->

<!-- Modals -->
<div id="updateAdminModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title update-title"></h4>
            </div>
            <div class="modal-body">
                
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mdlFnameAdmin">Firstname:</label>
                                <input type="text" class="form-control" id="mdlFnameAdmin" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mdlLnameAdmin">Lastname:</label>
                                <input type="text" class="form-control" id="mdlLnameAdmin" />
                            </div>
                        </div>
                    </div>
                    <div class="row">    
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mdlEmailAdmin">Email:</label>
                                <input type="text" class="form-control" id="mdlEmailAdmin" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mdlUnameAdmin">Username:</label>
                                <input type="text" class="form-control" id="mdlUnameAdmin" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mdlPwordAdmin">Password:</label>
                                <input type="text" class="form-control" id="mdlPwordAdmin" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mdlCodeAdmin">Admin Pin:</label>
                                <input type="text" class="form-control" id="mdlCodeAdmin" />
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="adminId" value="<?php echo $user['id']; ?>" />
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-primary pull-right" data-dismiss="modal" data-update="updateAdmin" id="updateAdmin">Update</button>
                <!-- <button type="button" class="btn btn-danger btn-sm pull-right" data-dismiss="modal" data-role="deleteAdmin" name="deleteAdmin">Delete</button> -->
            </div>
        </div>
    </div>
</div>
<div id="updateProfModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                <h4 class="modal-title updte-title"></h4>
            </div>
            <div class="modal-body">
                <form action="" method="post" role="form">
                    <div class="form-group">
                        <label for="mdlFnameProf">Firstname:</label>
                        <input type="text" class="form-control" id="mdlFnameProf" />
                    </div>
                    <div class="form-group">
                        <label for="mdlLnameProf">Lastname:</label>
                        <input type="text" class="form-control" id="mdlLnameProf" />
                    </div>
                    <div class="form-group">
                        <label for="mdlEmailProf">Email:</label>
                        <input type="text" class="form-control" id="mdlEmailProf" />
                    </div>
                    <div class="form-group">
                        <label for="mdlUnameProf">Username:</label>
                        <input type="text" class="form-control" id="mdlUnameProf" />
                    </div>
                    <!-- <div class="form-group">
                        <label for="mdlPwordProf">Password:</label>
                        <input type="text" class="form-control" id="mdlPwordProf" />
                    </div> -->
                    <input type="hidden" class="form-control" id="profId"/>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-default btn-sm pull-right" data-dismiss="modal" data-update="updateProf" id="updateProf">Update</button>
                <button type="button" class="btn btn-danger btn-sm pull-right" data-dismiss="modal" data-role="deleteProf" name="deleteProf">Delete</button>
            </div>
        </div>
    </div>
</div>
<div id="deleteProfModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                <h4 class="modal-title delete-title">Delete Profile</h4>
            </div>
            <form action="" method="post" role="form">
                <div class="modal-body delete-msg">
                    <!-- <p>Are you sure your want to delete this profile. Once deleted this profile can not be recovered. If you wish to continue press "Delete". If you are unsure press "Close".</p> -->
                    <!-- <input type="hidden" class="form-control" id="deleteProfId"> -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger btn-sm pull-right" data-dismiss="modal" data-delete="deleteProf" name="deleteProf" value="deleteProf" id="deleteProf">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="addProfModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add a Users</h4>
            </div>
            <div class="modal-body" id="addFrm">
                <form action="" method="post" role="form">
                    <div class="form-group">
                        <label for="addProfFname">Firstname:</label>
                        <input type="text" class="form-control" data-add="proffirstname" id="addProfFname" />
                    </div>
                    <div class="form-group">
                        <label for="addProfLname">Lastname:</label>
                        <input type="text" class="form-control" data-add="proflastname" id="addProfLname" />
                    </div>
                    <div class="form-group">
                        <label for="addProfEmail">Email:</label>
                        <input type="text" class="form-control" data-add="profemail" id="addProfEmail" />
                    </div>
                    <div class="form-group">
                        <label for="addProfUname">Username:</label>
                        <input type="text" class="form-control" data-add="profusername" id="addProfUname" />
                    </div>
                    <div class="form-group">
                        <label for="addProfPword">Password:</label>
                        <input type="text" class="form-control" data-add="profpassword" id="addProfPword" />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success btn-sm pull-right" data-dismiss="modal" data-save="saveProf" name="saveProf" id="saveProf">Save</button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
<script type="text/javascript" src="assets/js/editAdmin.js"></script>
<script type="text/javascript" src="assets/js/editUser.js"></script>




<!--
<div class="container">
    
    <div>
        <h2>Administrators</h2>
        <button type="button" class="btn btn-default btn-xs" data-role="addAdmin">Add Admin</button>
    </div>
	<table class="table table-sm table-bordered">
		<thead>
			<tr>
				<th>Firstname</th>
				<th>Lastname</th>
                <th>Email</th>
                <th>Username</th>
                <th>Password</th>
                <th>Admin Code</th>
                <th>Edit</th>
			</tr>
		</thead>
        <php
        
            // $conn = new PDO($db_host, $db_name, $db_user, $db_pass);
            $sql = "SELECT * FROM users WHERE id";
            // $adminResult = $conn->query($sql);
            $stmt = $conn->query($sql);
            
            // var_dump($stmt);
            
        ?>
        <tbody>
            <php while ($row = $stmt->fetch()) : ?>
                <php
                    echo '<tr id="' . $row['id'] . '">';
                        echo '<td data-target="adminfirstname">' . $row['firstname'] . '</td>';
                        echo '<td data-target="adminlastname">' . $row['lastname'] . '</td>';
                        echo '<td data-target="adminemail">' . $row['email'] . '</td>';
                        echo '<td data-target="adminusername">' . $row['username'] . '</td>';
                        echo '<td data-target="adminpassword">' . $row['password'] . '</td>';
                        echo '<td data-target="admincode">' . $row['admincode'] . '</td>';
                        echo '<td><button type="button" class="btn btn-default btn-xs edit" data-role="editAdmin">Edit</button></td>';
                    echo '</tr>';
                ?>
            <php endwhile; ?>
		</tbody>
	</table>
    <div id="updateAdminModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> --
                    <h4 class="modal-title updte-title"></h4>
                </div>
                <div class="modal-body">
                    <form action="" method="post" role="form">
                        <div class="form-group">
                            <label for="mdlFnameAdmin">Firstname:</label>
                            <input type="text" class="form-control" id="mdlFnameAdmin" />
                        </div>
                        <div class="form-group">
                            <label for="mdlLnameAdmin">Lastname:</label>
                            <input type="text" class="form-control" id="mdlLnameAdmin" />
                        </div>
                        <div class="form-group">
                            <label for="mdlEmailAdmin">Email:</label>
                            <input type="text" class="form-control" id="mdlEmailAdmin" />
                        </div>
                        <div class="form-group">
                            <label for="mdlUnameAdmin">Username:</label>
                            <input type="text" class="form-control" id="mdlUnameAdmin" />
                        </div>
                        <div class="form-group">
                            <label for="mdlPwordAdmin">Password:</label>
                            <input type="text" class="form-control" id="mdlPwordAdmin" />
                        </div>
                        <div class="form-group">
                            <label for="mdlCodeAdmin">Admin Pin:</label>
                            <input type="text" class="form-control" id="mdlCodeAdmin" />
                        </div>
                        <input type="hidden" class="form-control" id="adminId"/>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-default btn-sm pull-right" data-dismiss="modal" data-update="updateAdmin" id="updateAdmin">Update</button>
                    <button type="button" class="btn btn-danger btn-sm pull-right" data-dismiss="modal" data-role="deleteAdmin" name="deleteAdmin">Delete</button>
                </div>
            </div>
        </div>
    </div>
    <div id="deleteAdminModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> --
                    <h4 class="modal-title delete-title">Delete Administrator</h4>
                </div>
                <form action="" method="post" role="form">
                    <div class="modal-body delete-msg">
                        <!-- <p>Are you sure your want to delete this profile. Once deleted this profile can not be recovered. If you wish to continue press "Delete". If you are unsure press "Close".</p> -->
                        <!-- <input type="hidden" class="form-control" id="deleteProfId"> --
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-danger btn-sm pull-right" data-dismiss="modal" data-delete="deleteAdmin" name="deleteAdmin" value="deleteAdmin" id="deleteAdmin">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="addAdminModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add a Administrators</h4>
                </div>
                <div class="modal-body" id="addFrm">
                    <form action="" method="post" role="form">
                        <div class="form-group">
                            <label for="addAdminFname">Firstname:</label>
                            <input type="text" class="form-control" data-add="adminfirstname" id="addAdminFname" />
                        </div>
                        <div class="form-group">
                            <label for="addAdminLname">Lastname:</label>
                            <input type="text" class="form-control" data-add="adminlastname" id="addAdminLname" />
                        </div>
                        <div class="form-group">
                            <label for="addAdminEmail">Email:</label>
                            <input type="text" class="form-control" data-add="adminemail" id="addAdminEmail" />
                        </div>
                        <div class="form-group">
                            <label for="addAdminUname">Username:</label>
                            <input type="text" class="form-control" data-add="adminusername" id="addAdminUname" />
                        </div>
                        <div class="form-group">
                            <label for="addAdminPword">Password:</label>
                            <input type="text" class="form-control" data-add="adminpassword" id="addAdminPword" />
                        </div>
                        <div class="form-group">
                            <label for="addAdminCode">Code:</label>
                            <input type="text" class="form-control" data-add="admincode" id="addAdminCode" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success btn-sm pull-right" data-dismiss="modal" data-save="saveAdmin" name="saveAdmin" id="saveAdmin">Save</button>
                </div>
            </div>
        </div>
    </div>

</div><!-- end .container -->