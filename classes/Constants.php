<?php

	/**
	 * Gloable messages for a mixutre of errors
	 * 
	 */
	class Constants {
		public static $invalidRequest    = "Invalid request.";
		public static $adminUpdated      = "Administrator updated.";
		public static $profileUpdated    = "Profile updated.";
		public static $profileSaved      = "Profile added.";
		public static $profileDeleted    = "Profile deleted.";
		public static $cannotDeleteSelf  = "You cannot delete your own account.";
		public static $cannotDemoteSelf = "You cannot remove your own admin role.";
		public static $unknownAction     = "Unknown action.";

		// for unregistered user
		public static $emailInvalid        = "Invalid email";
		public static $passwordsDontMatch  = "Passwords don't match";
		public static $passwordLength      = "Password must be at least 8 characters";
		public static $usernameEmailTaken  = "Username or email already exists";
		public static $registerSuccess     = "Account created. \n You can now log in.";
		public static $profileSaveError    = "Could not save the profile. Please try again.";

		// mine
		public static $loginFailed = "Username or Password is incorrect";
		public static $fieldEmpty = "One or more fields are empty! Please fill in all fields";
		public static $logoutConfirmed = "Logged Out!";
		public static $notice404 = "Page does not exist";
		public static $noticeNotLoggedIn = "You must be logged in!";
		public static $csrfError = 'Your form expired. Please try again.';
		public static $noticeForbidden = 'User role mistmatch.';
		public static $noticeUserRoleIssue = 'Incorrect User Role.';

		// post and avatar
		public static $avatarUpdated       = "Profile picture updated.";
		public static $headerImageUpdated  = "Header image updated.";
		public static $postCreated         = "Post added.";
		public static $postDeleted         = "Post deleted.";
		public static $postTitleLength     = "Post title must be 150 characters or fewer.";
		public static $notAllowed          = "You are not allowed to do that.";
		
		// post management
		// public static $postCreated     = "Post published.";
		public static $postUpdated     = "Post updated.";
		// public static $postDeleted     = "Post deleted.";
		public static $postShown       = "Post is now visible on your profile.";
		public static $postHidden      = "Post is now hidden from your profile.";
		// public static $postTitleLength = "Post title must be 150 characters or fewer.";
		// public static $notAllowed      = "You are not allowed to do that.";
		
		
		// public static function loginNotice() {
		// 	$notice = '<div class="alert alert-warning" role="alert">self::loginFailed;</div>';
		// 	return $notice;
		// }

	}
?>