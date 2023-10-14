$(document).ready(function() {
    $('#snils').keyup(function() {
        var snils = $(this).val();
        if(snils.length == 11 && $.isNumeric(snils)) {
            $('#submitBtn').prop('disabled', false);
        } else {
            $('#submitBtn').prop('disabled', true);
        }
    });
});