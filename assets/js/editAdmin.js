$(document).ready(function() {
	/**
		Admin Page
	*/
	
	// toogle modal for updating fields
    $(document).on('click', 'button[data-role=editAdmin]', function() {
        $('#updateAdminModal').modal('toggle');
        $('.update-title').html('Upadate Administrator');
    });
    
	/**
     * sends the request to update changes in database
    // V 1
    // $('#updateAdmin').click(function() {
    //     let id = $('#adminId').val();// right here
    //     let firstname = $('#mdlFnameAdmin').val();
    //     let lastname = $('#mdlLnameAdmin').val();
    //     let email = $('#mdlEmailAdmin').val();
    //     let username = $('#mdlUnameAdmin').val();
    //     let password = $('#mdlPwordAdmin').val();
    //     let admincode = $('#mdlCodeAdmin').val();

    //     $.ajax({
    //         url: APP_URL + '/ajax/EditAdmin.php',
    //         type: 'POST',
    //         // async: false,
    //         // dataType: 'json',
    //         data: {
    //             id:id,
    //             firstname:firstname,
    //             lastname:lastname,
    //             email:email,
    //             username:username,
    //             password:password,
    //             admincode:admincode
    //         },
    //         success: function() {
    //             // console.log(data);
    //             location.reload();
    //         },
    //         error: function(xhr){
    //             alert("Request Failed! Error: " + xhr.status );
    //         }
    //     });
    // });
    */


	// opens modal warning for deleting profile
    $(document).on('click', 'button[data-role=deleteAdmin]', function() {
        $('#deleteAdminModal').modal('toggle');
        $('.delete-title').html('WARNING!');
        $('.delete-msg').html('<p>Are you sure you want to delete administrator? Once deleted this can not be recovered. If you wish to continue press "Delete". If you are unsure press "Close".</p>');
    });
    
	// Deletes the profile
    $('#deleteAdmin').click(function(){
        let id = $('#adminId').val(),
            trId = '#' + id;
        $.ajax({
            url: 'connection.php',
            type: 'POST',
            // async: false,
            data: {
                button:$(this).data('delete'),
                id:id
            },
            success: function(data) {
                window.location.reload(true);
            },
            error: function(){
                alert("error in ajax form submission");
            }
        });
    });
    
	// opens the add profile modal
    // $(document).on('click', 'button[data-role=addAdmin]', function(){
    //     $('#addAdminModal').modal('toggle');
    // });
    
	// sends form values
    // $('#saveAdmin').click(function(){
    //     /*
    //     // generates profile id number
    //     var tr = $('tbody').children('tr');// this needed to count tr
    //     var trArr = [];// blnk array gets filled later

    //     // loop each row, gts tr id and places it in array
    //     $(tr).each(function(){
    //         var trId = $(this).attr('id');
    //         trArr.push(trId);
    //     });

    //     var lgId = Math.max.apply(Math, trArr);// finds largest id with in table
    //     var lgIdNew = lgId + 1;

    //     vars of stored fields
    //     var id = parseInt(lgIdNew);
    //     */
    //     let firstname = $('#addAdminFname').val();
    //     let lastname = $('#addAdminLname').val();
    //     let email = $('#addAdminEmail').val();
    //     let username = $('#addAdminUname').val();
    //     let password = $('#addAdminPword').val();
    //     let admincode = $('#addAdminCode').val();

    //     $.ajax({
    //         url: 'connection.php',
    //         type: 'POST',
    //         // async: false,
    //         data: {
    //             button:$(this).data('save'),
    //             firstname:firstname,
    //             lastname:lastname,
    //             email:email,
    //             username:username,
    //             password:password,
    //             admincode:admincode
    //         },
    //         success: function(data) {
    //             $('#addAdminFname').val(firstname);
    //             $('#addAdminLname').val(lastname);
    //             $('#addAdminEmail').val(email);
    //             $('#addAdminUname').val(username);
    //             $('#addAdminPword').val(password);
    //             $('#addAdminCode').val(admincode);
    //             window.location.reload(true);
    //         },
    //         error: function(){
    //             alert("error in ajax form submission");
    //         }
    //     });
    // });

});
