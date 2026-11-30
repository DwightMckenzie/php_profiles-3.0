<?php
    declare(strict_types=1);
    
    require_once "classes/Config.php";
    require_once "classes/Session.php";
    require_once 'handlers/helpers.php';

    // Only users may view this page. Redirects before any output.
    Session::requireRole('user');

    // page info
    $pg_title = 'User Page';
    $pg_class = 'user';
    $pg_desc = 'Here is were sub user profile';
    $pg_keywords = 'user, profile';
    // $jumbotronText = 'Welcome there';

    // Load the logged-in admin's own record
    $stmt = $conn->prepare(
        "SELECT id, firstname, lastname, email, username, role, entry_date
        FROM users WHERE id = :id LIMIT 1"
    );
    $stmt->execute([':id' => Session::get('user_id')]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Session refers to a deleted account
        Session::destroySession();
    }

    require_once "includes/header.php";

?>

<!-- SECTION: User infomration -->
<div class="container user-information">
    <div class="row">
        <div class="col-md-12">
            <h2 class="section-title">Welcome: <?php echo e($user['firstname']); ?></h2>
        </div>
    </div>
    <div class="row">
        <!-- Left: Avatar and identity -->
        <div class="col-md-3 col-left">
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

                    <!-- <div class="profile-name"><php echo e($user['username']); ?></div>
                    <div class="profile-email"><php echo e($user['email']); ?></div> -->
                
                </div>
            </div>
        </div>

        <!-- Middle: Profile settings form -->
        <div class="col-md-6 col-middle">
            <div class="row">
                <div class="col-md-4">
                    <strong>First Name:</strong>
                    <div><?php echo e($user['firstname']); ?></div>
                </div>
                <div class="col-md-4">
                    <strong>Last Name:</strong>
                    <div><?php echo e($user['lastname']); ?></div>
                </div>
                <div class="col-md-4">
                    <strong>Email:</strong>
                    <div><?php echo e($user['email']); ?></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <strong>Userame:</strong>
                    <div><?php echo e($user['username']); ?></div>
                </div>
                <div class="col-md-4">
                    <strong>User Role:</strong>
                    <div><?php echo e($user['role']); ?></div>
                </div>
                <div class="col-md-4">
                    <strong>Entry Date</strong>
                    <div><?php echo e($user['entry_date']); ?></div>
                </div>
            </div>

            <!-- <div class="row">
                <div class="col-md-12">
                    <button type="button" class="btn btn-sm btn-primary" data-modal="editAdmin">Edit</button>
                </div>
            </div> -->

        </div>

        <!-- Right: Experience -->
        <div class="col-md-3 col-right">
            <div class="row">
                <div class="col-md-12">  
                    <a href="logout.php" class="btn btn-sm btn-primary pull-right">Logout</a>
                </div>
            </div>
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

<!-- SECTION: message -->
<div class="container">
    <?php if ($msg = Session::getFlash('success')): ?>
        <!-- <div class="alert alert-success alert-dismissible" role="alert"> -->
        <div class="alert alert-success" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
            <p><?= e($msg) ?></p>
        </div>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('error')): ?>
        <!-- <div class="alert alert-danger alert-dismissible" role="alert"> -->
        <div class="alert alert-danger" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
            <p><?= e($msg) ?></p>
        </div>
    <?php endif; ?>
</div>

<!-- SECTION: posts -->
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <!-- existing profile section stays here -->
        <?php
            $me = (int) Session::get('user_id');
            require_once "includes/my-posts.php";
        ?>
        <!-- existing footer / other sections stay here -->
        </div>
    </div>
</div>

<!-- Modals -->
<div id="editUserModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" role="form" action="handlers/administrator.php">
                
                <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" id="editUserId" name="id" value="">
            
                <div class="modal-header">
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                    <h4 class="modal-title">Edit User</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserFirstname">Firstname:</label>
                                <input type="text" class="form-control" id="editUserFirstname" name="firstname" value="" placeholder="Firstname" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserLastname">Lastname:</label>
                                <input type="text" class="form-control" id="editUserLastname" name="lastname" value="" placeholder="Lastname" />
                            </div>
                        </div>
                    </div>
                    <div class="row">    
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserEmail">Email:</label>
                                <input type="email" class="form-control" id="editUserEmail" name="email" value="" placeholder="Email" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserUsername">Username:</label>
                                <input type="text" class="form-control" id="editUserUsername" name="username" value="" placeholder="Username">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserRole">User Role:</label>
                                <select class="form-control" id="editUserRole" name="role" value="">
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserPin">Admin Code:</label>
                                <input type="password" class="form-control" id="editUserPin" name="admincode" value="" placeholder="New PIN (leave blank to keep)" autocomplete="new-password"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserPassword1">Password:</label>
                                <input type="password" class="form-control" id="editUserPassword1" name="password1" value="" placeholder="New password (leave blank to keep)" autocomplete="new-password"/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editUserPassword2">Confirm Password:</label>
                                <input type="password" class="form-control" id="editUserPassword2" name="password2" value="" placeholder="Confirm password" autocomplete="confirm password"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm pull-right" name="action" value="updateProf">Update</button>
                    <!-- <button type="button" class="btn btn-danger btn-sm pull-right" data-dismiss="modal" data-role="deleteProf" name="deleteProf">Delete</button> -->
                </div>
            </form>
        </div>
    </div>
</div>

<div id="newPostModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="handlers/posts.php">
                <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" name="action" value="create">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">New post</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="newPostTitle">Title</label>
                        <input type="text" class="form-control" id="newPostTitle" name="title" maxlength="150" required>
                    </div>
                    <div class="form-group">
                        <label for="newPostBody">Body</label>
                        <textarea class="form-control" id="newPostBody" name="body" rows="5" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success btn-sm pull-right">Publish</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php require_once 'includes/footer.php'; ?>
<script type="text/javascript" src="assets/js/editUser.js"></script>