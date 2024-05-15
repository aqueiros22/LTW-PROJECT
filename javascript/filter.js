$(document).ready(function(){
    $('#filter-form').on('submit', function(e){
        e.preventDefault();

        $.ajax({
            url: '../actions/action_filter.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response){
                // Remove the old items
                $('#items').empty();

                // Add the new filtered items
                $('#items').html(response);
            }
        });
    });
});