<?php
  $stmt = $conn->prepare(
      "SELECT id, title, body, visible, created_at
      FROM posts
      WHERE author_id = :me
      ORDER BY created_at DESC"
  );
  $stmt->execute([':me' => $me]);
  $myPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>
  <div class="container">
      <div class="row">
          <div class="col-md-6"><h2>My posts</h2></div>
          <div class="col-md-6">
              <button type="button" class="btn btn-sm btn-primary pull-right"
                      data-toggle="modal" data-target="#newPostModal">New post</button>
          </div>
      </div>

      <?php if (empty($myPosts)): ?>
          <p>You haven't posted yet.</p>
      <?php endif; ?>

      <?php foreach ($myPosts as $post):
          $isVisible = (int) $post['visible'] === 1;
      ?>
          <article class="post">
              <h4>
                  <?= e($post['title']) ?>
                  <?php if (!$isVisible): ?>
                      <span class="label label-default">Hidden</span>
                  <?php endif; ?>
              </h4>
              <p class="text-muted"><?= e($post['created_at']) ?></p>
              <p><?= nl2br(e($post['body'])) ?></p>

              <!-- Edit: opens inline, no JavaScript needed -->
              <details>
                  <summary>Edit</summary>
                  <form method="post" action="handlers/posts.php">
                      <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
                      <div class="form-group">
                          <input type="text" class="form-control" name="title" maxlength="150"
                                value="<?= e($post['title']) ?>">
                      </div>
                      <div class="form-group">
                          <textarea class="form-control" name="body" rows="4"><?= e($post['body']) ?></textarea>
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
                      <?= $isVisible ? 'Hide' : 'Show' ?>
                  </button>
              </form>

              <form method="post" action="handlers/posts.php" style="display:inline"
                    onsubmit="return confirm('Delete this post?');">
                  <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
          </article>
          <hr>
      <?php endforeach; ?>
  </div>