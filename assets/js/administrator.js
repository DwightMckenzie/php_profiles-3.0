$(document).ready(function () {
  /**
   * Administrator
   * 
   */ 
  // $(document).on('click', 'button[data-modal=editAdmin]', function () {
  //   $('#editAdminModal').modal('toggle');
  //   $('.update-title').html('Update Administrator');
  // });



  /**
   * User
   * 
   */
  $(document).on('click', 'button[data-modal=editUser]', function () {
    $('#editUserModal').modal('toggle');
    // $('.updte-title').html('Upadate or Delete profile');
    
    // get the user id of the current row
    let rowId = $(this).closest('tr').attr('id');
    let userId = '#'+rowId;
    let mdlUserId = $('#editUserId').val(rowId);

    // set the values in the form fields
    $('#editUserFirstname').val($(userId).children('td[data-user=userFirstname]').text());
    $('#editUserLastname').val($(userId).children('td[data-user=userLastname]').text());
    $('#editUserEmail').val($(userId).children('td[data-user=userEmail]').text());
    $('#editUserUsername').val($(userId).children('td[data-user=userUsername]').text());
    $('#editUserRole').val($(userId).children('td[data-user=userRole]').text());
    $('#editUserPin, #editUserPassword1, #editUserPassword2').val('');

  });

  $(document).on('click', 'button[data-modal=addUser]', function(){
    $('#addUserModal').modal('toggle');
  });

  $(document).on('click', 'button[data-modal=deleteUser]', function () {
    $('#deleteUserModal').modal('toggle');
    $('.delete-title').html('WARNING!');
    $('.delete-msg').html('<p>Are you sure you want to delete administrator? Once deleted this can not be recovered. If you wish to continue press "Delete". If you are unsure press "Close".</p>');
  
    let rowId = $(this).closest('tr').attr('id');
    let mdlUserId = $('#deleteUserId').val(rowId);

  });

});