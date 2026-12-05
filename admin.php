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

<!-- User infomration -->
<div class="container user-information">
	<div class="row">
		<h2 class="section-title">User Information:</h2>
	</div>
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
					<!--
					<div class="profile-name"><php echo $user['username']; ?></div>
					<div class="profile-email"><php echo $user['email']; ?></div>
					-->
				</div>
			</div>
		</div>

		<!-- Middle: Profile settings form -->
		<div class="col-md-8 col-middle">
				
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
								<div><?php echo $user['role']; ?></div>
						</div>
						<div class="col-md-4">
								<strong>Created Date:</strong>
								<div><?php echo $user['entry_date']; ?></div>
						</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						<strong>Profile URL:</strong>
						<div><a href="http://192.168.1.120/php_profiles-3.0/profile.php?username=<?php echo $user['username']; ?>">Your Profile</a></div>
					</div>
				</div>
		
		</div>

		<!-- Right: Experience -->
		<div class="col-md-2 col-right">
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
<div class="container content">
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

	<div class="row navigation">
		<div class="col-md-12">
			<!-- <h3>Tabs</h3> -->
			<ul class="nav nav-tabs">
				<li><a href="#paneUsers" data-toggle="tab" aria-expanded="false">Users</a></li>
				<li class="active" ><a href="#panePosts" data-toggle="tab" aria-expanded="true">Posts</a></li>
				<li><a href="#paneMedia" data-toggle="tab" aria-expanded="false">Media</a></li>
				<li><a href="logout.php">Logout</a></li>
			</ul>
		</div>
	</div>
	
	<div class="row panes">
		<div class="col-md-12 tab-content">
			<div class="tab-pane fade" role="tabpanel" id="paneUsers">
				<div class="row">
					<div class="col-md-10">
						<h2 style="margin-top:0px;">Current Users:</h2>
					</div>	
					<div class="col-md-2">
						<button type="button" class="btn btn-sm btn-primary pull-right" data-toggle="modal" data-target="#addUserModal">Add Profile</button>
					</div>
				</div>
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
			<div class="tab-pane fade active in posts" role="tabpanel" id="panePosts">
				<!-- existing profile section stays here -->
				<?php
					$me = (int) Session::get('user_id');
					require_once "includes/my-posts.php";
				?>
				<!-- existing footer / other sections stay here -->
			</div>
			<div class="tab-pane fade" role="tabpanel" id="paneMedia">
				<div class="row">
					<div class="col-md-10">
						<h2 style="margin-top:0px;">Media:</h2>
					</div>	
					<div class="col-md-2">
						<button type="button" class="btn btn-sm btn-primary pull-right" data-toggle="modal" data-target="#addMediaModal">Add Media</button>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">

						Awaiting media grid
						
					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<!-- accordian --
<div class="container">
	<div class="row">
		<div class="col-md-12">

			<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
				<div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingOne">
						<h4 class="panel-title">
							<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
								Collapsible Group Item #1
							</a>
						</h4>
					</div>
					<div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
						<div class="panel-body">
							Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
						</div>
					</div>
				</div>
				<div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingTwo">
						<h4 class="panel-title">
							<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
								Collapsible Group Item #2
							</a>
						</h4>
					</div>
					<div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
						<div class="panel-body">
							Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
						</div>
					</div>
				</div>
				<div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingThree">
						<h4 class="panel-title">
							<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
								Collapsible Group Item #3
							</a>
						</h4>
					</div>
					<div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
						<div class="panel-body">
							Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>-->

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
