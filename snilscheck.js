$(document).ready(function() {
    $('#snils').keyup(function() {
        var snils = $(this).val();
        if(snils.length == 11 && $.isNumeric(snils)) {
            $('#createPdfButton').prop('disabled', false);
        } else {
            $('#createPdfButton').prop('disabled', true);
        }
    });
});