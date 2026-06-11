// Confirm delete action
$(document).on('click', '.delete-btn', function(){
    return confirm("Are you sure you want to delete this item?");
});

// Simple form validation example
$(document).ready(function(){
    $('form').submit(function(){
        let valid = true;
        $(this).find('input[required]').each(function(){
            if($(this).val() === '') valid = false;
        });
        if(!valid) alert('Please fill all required fields!');
        return valid;
    });
});