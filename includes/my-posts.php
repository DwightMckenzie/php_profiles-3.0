<?php
	$sql = "SELECT id, title, body, visible, created_at
					FROM posts
					WHERE author_id = :me
					ORDER BY created_at DESC";
  $stmt = $conn->prepare($sql);
  $stmt->execute([':me' => $me]);
  $myPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
  <!-- <div class="container">-->
		<div class="row heading">
			<div class="col-md-10">
				<h2>User Posts:</h2>
			</div>
			<div class="col-md-2">
				<button type="button" class="btn btn-sm btn-primary pull-right" data-toggle="modal" data-target="#newPostModal">New post</button>
			</div>
		</div>

		<div class="row articles">
			<div class="col-md-12">
				<?php if (empty($myPosts)): ?>
					<p>You haven't posted yet.</p>
				<?php endif; ?>

				<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
					<?php 
						$counter = -1;
						foreach ($myPosts as $post):
						$counter++;
						$isVisible = (int) $post['visible'] === 1;
					?>

					<div class="panel panel-default">
						<div class="panel-heading" role="tab" id="headingOne">
							<h4 class="panel-title">
								<a role="button" data-toggle="collapse" data-parent="#accordion" href="#article-<?= $counter; ?>" aria-expanded="false" aria-controls="article-<?= $counter; ?>">
									<?= e($post['title']) ?>
								</a>
								<?php if (!$isVisible): ?>
									<span class="label label-default non-visible pull-right"><i class="fa fa-eye-slash" aria-hidden="true"></i></span>
								<?php endif; ?>
							</h4>
						</div>
						<div id="article-<?= $counter; ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
							<div class="panel-body">	
								<p class="text-muted"><?= e($post['created_at']) ?></p>
								<p><?= nl2br(e($post['body'])) ?></p>
							
								<details>
									<summary><i class="fa fa-pencil-square-o" aria-hidden="true"></i></summary>
									<form method="post" action="handlers/posts.php" class="edit">
										<input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
										<input type="hidden" name="action" value="update">
										<input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
										<div class="form-group">
											<label for="articleTitle">Title:</label>
											<input type="text" class="form-control" id="articleTitle" name="title" maxlength="150"
															value="<?= e($post['title']) ?>">
										</div>
										<div class="form-group">
											<label for="articleBody">Content:</label>
											<textarea class="form-control" id="articleBody" name="body" rows="4"><?= e($post['body']) ?></textarea>
										</div>
										<button type="submit" class="btn btn-sm btn-primary">Save</button>
									</form>									
								</details>

								<!-- Show / hide on the public profile -->
								<form method="post" action="handlers/posts.php" style="display:inline">
									<input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
									<input type="hidden" name="action" value="visibility">
									<input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
									<input type="hidden" name="visible" value="<?= $isVisible ? '0' : '1' ?>">
									<button type="submit" class="btn btn-sm btn-default">
										<?= $isVisible ? '<i class="fa fa-eye-slash" aria-hidden="true"></i>' : '<i class="fa fa-eye" aria-hidden="true"></i>' ?>
									</button>
								</form>
								

								<form method="post" action="handlers/posts.php" style="display:inline" onsubmit="return confirm('Delete this post?');">
									<input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
									<input type="hidden" name="action" value="delete">
									<input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
									<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></button>
								</form>

							</div>
						</div>
					</div>

					<?php endforeach; ?>
				</div><!-- end panel group -->
			</div><!-- end col-md-12 -->
		</div><!-- end row -->


		<!-- ORIGINAL
		<div class="row articles">
			<div class="col-md-12">
			<php if (empty($myPosts)): ?>
				<p>You haven't posted yet.</p>
			<php endif; ?>

			<php foreach ($myPosts as $post):
				$isVisible = (int) $post['visible'] === 1;
			?>
				<article class="panel panel-default">
					<div class="panel-heading">
						<h4>
							<= e($post['title']) ?>
							<php if (!$isVisible): ?>
								<span class="label label-default"><i class="fa fa-eye-slash" aria-hidden="true"></i></span>
							<php endif; ?>
						</h4>
					</div>

					<div class="panel-body">

						<p class="text-muted"><= e($post['created_at']) ?></p>
						<p><= nl2br(e($post['body'])) ?></p>

						<!-- Edit: opens inline, no JavaScript needed --
						<details>
							<summary><i class="fa fa-pencil-square-o" aria-hidden="true"></i></summary>
							<form method="post" action="handlers/posts.php" class="edit">
								<input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
								<input type="hidden" name="action" value="update">
								<input type="hidden" name="post_id" value="<= (int) $post['id'] ?>">
								<div class="form-group">
									<input type="text" class="form-control" name="title" maxlength="150"
													value="<= e($post['title']) ?>">
								</div>
								<div class="form-group">
									<textarea class="form-control" name="body" rows="4"><= e($post['body']) ?></textarea>
								</div>
								<button type="submit" class="btn btn-sm btn-primary">Save</button>
							</form>
						</details>

							<!-- Show / hide on the public profile --
							<form method="post" action="handlers/posts.php" style="display:inline">
								<input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
								<input type="hidden" name="action" value="visibility">
								<input type="hidden" name="post_id" value="<= (int) $post['id'] ?>">
								<input type="hidden" name="visible" value="<= $isVisible ? '0' : '1' ?>">
								<button type="submit" class="btn btn-sm btn-default">
										<= $isVisible ? 'Hide' : 'Show' ?>
								</button>
							</form>

							<form method="post" action="handlers/posts.php" style="display:inline"
										onsubmit="return confirm('Delete this post?');">
								<input type="hidden" name="csrf" value="<= e(Session::csrfToken()) ?>">
								<input type="hidden" name="action" value="delete">
								<input type="hidden" name="post_id" value="<= (int) $post['id'] ?>">
								<button type="submit" class="btn btn-sm btn-danger">Delete</button>
							</form>

						</div>

				</article>
				<hr>
			<php endforeach; ?>
			</div>
		</div><!-- articles --
	</div><!-- container -->