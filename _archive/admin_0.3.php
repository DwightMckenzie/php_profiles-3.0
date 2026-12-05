<?php
	declare(strict_types=1);

	require_once "classes/Config.php";
	require_once "classes/Session.php";
	require_once 'handlers/helpers.php';

	// Only admins may view this page. Redirects before any output.
	Session::requireRole('admin');

	// Page info
	$pg_title    = 'Admin Page';
	$pg_class    = 'admin';
	$pg_desc     = 'Admin profile and user management';
	$pg_keywords = 'admin, profile';

	// Load the logged-in admin's own record
	$sql = "SELECT id, firstname, lastname, email, username, role, entry_date
					FROM users WHERE id = :id LIMIT 1";
	$stmt = $conn->prepare($sql);
	$stmt->execute([':id' => Session::get('user_id')]);
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$user) {
		// Session refers to a deleted account
		Session::destroySession();
	}

	require_once 'includes/header.php';
    
?>

<div class="wrapper">

	<!-- Sidebar Holder -->
	<nav id="sidebar">
		<div class="sidebar-header">
			<h4><?= $user['username']; ?></h4>
		</div>
		
		<ul class="nav nav-pills nav-stacked">
			<li><a href="#paneProfile" data-toggle="tab">Profile</a></li>
			<li><a href="#paneUsers" data-toggle="tab">Users</a></li>
			<li><a href="#panePosts" data-toggle="tab">Posts</a></li>
			<li><a href="logout.php">Logout</a></li>
		</ul>
	</nav>

	<!-- Page Content Holder -->
	<div id="content">
		<!-- SECTION: message -->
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

    <button type="button" id="sidebarCollapse" class="btn btn-info navbar-btn">
			<!-- <i class="glyphicon glyphicon-align-left"></i><span></span> -->
			<i class="fa fa-angle-left" aria-hidden="true"></i>
		</button>

		<!-- <div class="container-fluid tab-content"> -->
		<div class="tab-pane fade in active" id="paneProfile">

			<div class="row">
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
			</div>
	
			<div class="row">
					<div class="col-md-3">
							<strong>First Name:</strong>
							<div><?php echo e($user['firstname']); ?></div>
					</div>
					<div class="col-md-3">
							<strong>Last Name:</strong>
							<div><?php echo e($user['lastname']); ?></div>
					</div>
					<div class="col-md-3">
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

		<div class="tab-pane fade" id="paneUsers">
			<div class="table-responsive">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<!-- <th>Firstname</th>
							<th>Lastname</th> -->
							<th>Username</th>
							<th>Email</th>
							<th>Role</th>
							<th>Action</th>
						</tr>
					</thead>
					<?php
						$stmt = $conn->query(
							"SELECT id, firstname, lastname, email, username, role
							FROM users ORDER BY id"
						);
					?>
					<tbody>
						<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
							<tr id="<?= e($row['id']) ?>">
								<!-- <td data-user="userFirstname"><= e($row['firstname']) ?></td>
								<td data-user="userLastname"><= e($row['lastname']) ?></td> -->
								<td data-user="userUsername"><?= e($row['username']) ?></td>
								<td data-user="userEmail"><?= e($row['email']) ?></td>
								<td data-user="userRole"><?= e($row['role']) ?></td>
								<td>
									<button type="button" class="btn btn-sm" data-modal="editUser"><i class="fa fa-pencil" aria-hidden="true"></i></button>
									<button type="button" class="btn btn-sm" data-modal="deleteUser" <?php echo $user['id'] === $row['id'] ? 'disabled' : ''; ?> style="filter:<?php echo $user['id'] === $row['id'] ? 'opacity(0.5);' : 'opacity(1);'; ?>" ><i class="fa fa-trash-o" aria-hidden="true"></i></button>
								</td>
							</tr>
						<?php endwhile; ?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="tab-pane fade" id="panePosts">
			<!-- existing profile section stays here -->
			<?php
				$me = (int) Session::get('user_id');
				require_once "includes/my-posts.php";
			?>
			<!-- existing footer / other sections stay here -->
		</div>

	</div><!-- end #content -->


	<div class="container">
  <h3>Tabs</h3>
  <ul class="nav nav-tabs">
    <li class="active"><a href="#">Home</a></li>
    <li><a href="#">Menu 1</a></li>
    <li><a href="#">Menu 2</a></li>
    <li><a href="#">Menu 3</a></li>
  </ul>
  <br>
  <p><strong>Note:</strong> This example shows how to create a basic navigation tab. It is not toggleable/dynamic yet (you can't click on the links to display different content)- see the last example in the Bootstrap Tabs and Pills Tutorial to find out how this can be done.</p>
</div>



</div><!-- end .wrapper -->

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
<div id="deleteUserModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form  method="post" role="form" action="handlers/administrator.php">
                
                <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
                <input type="hidden" id="deleteUserId" name="id" value="">
            
                <div class="modal-header">
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                    <h4 class="modal-title delete-title">Delete User</h4>
                </div>
                <div class="modal-body delete-msg">
                    <!-- <p>Are you sure your want to delete this profile. Once deleted this profile can not be recovered. If you wish to continue press "Delete". If you are unsure press "Close".</p> -->
                    <!-- <input type="hidden" class="form-control" id="deleteProfId"> -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-danger pull-right" name="action" value="deleteProf">Delete</button>
                </div>

            </form>
        </div>
    </div>
</div>
<div id="addUserModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form  method="post" role="form" action="handlers/register.php">

                <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
                <!-- <input type="hidden" id="userId" name="user-id" value=""> -->

                <div class="modal-header">
                    <h4 class="modal-title">Add User</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserFirstname">Firstname:</label>
                                <input type="text" class="form-control" id="addUserFirstname" name="firstname" value="" placeholder="Firstname" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserLastname">Lastname:</label>
                                <input type="text" class="form-control" id="addUserLastname" name="lastname" value="" placeholder="Lastname" />
                            </div>
                        </div>
                    </div>
                    <div class="row">    
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserEmail">Email:</label>
                                <input type="email" class="form-control" id="addUserEmail" name="email" value="" placeholder="Email" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserUsername">Username:</label>
                                <input type="text" class="form-control" id="addUserUsername" name="username" value="" placeholder="Username" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserRole">User Role:</label>
                                <select class="form-control" id="addUserRole" name="role" value="">
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserPin">Admin Pin:</label>
                                <input type="password" class="form-control" id="addUserPin" name="admincode" value="" placeholder="New PIN (leave blank to keep)" autocomplete="new-pin"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserPassword1">Password:</label>
                                <input type="password" class="form-control" id="addUserPassword1" name="password1" value="" placeholder="Password" autocomplete="password"/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addUserPassword2">Confirm Password:</label>
                                <input type="password" class="form-control" id="addUserPassword2" name="password2" value="" placeholder="Confirm password" autocomplete="confirm password"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-primary pull-right" name="action" value="saveProf">Save</button>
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
<script type="text/javascript" src="assets/js/administrator.js"></script>
<script type="text/javascript" src="assets/js/sidebar-menu.js"></script>
<!-- <script type="text/javascript" src="assets/js/editUser.js"></script> -->
