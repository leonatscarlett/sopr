$('#appointments input, #appointments select').on('input', function () {
    var fieldName = $(this).attr('id');
    var dateValue = $(this).val();
    saveData(fieldName, dateValue);
});
function showBanner() {
    $('#messageBanner').addClass('show');
    setTimeout(function () {
        hideBanner();
    }, 5000); // скрываем баннер после 5 секунд
}
function saveData(fieldName, dateValue) {
    var snils = $('#snils').val();
    if (!snils && fieldName !== 'snils') {
        $('#messageBanner').removeClass('success error').addClass('error').fadeIn();
        $('.messageText').addClass('error').html('<span class="messageIcon" style="background-image: url(/img/red-cross.png)"></span>Пустое значение СНИЛС.');
        setTimeout(function () {
            hideBanner();
        }, 3000);
        return;
    }
    $('#messageBanner').removeClass('success error').addClass('progress');
    $('.messageText').html('');
    $.post('experimentalsave.php', { snils: snils, field: fieldName, value: dateValue })
        .done(function (response) {
            var data = JSON.parse(response);
            if (data.hasOwnProperty('success')) {
                $('#messageBanner').removeClass('progress').addClass('success').css({ 'background-color': '#e3f5e3', 'opacity': 1 }).fadeIn();
                $('.messageText').addClass('success').html('<span class="messageIcon" style="background-image: url(/img/green-check.png)"></span>' + data['success']);
            } else if (data.hasOwnProperty('error')) { // если есть поле "error" в объекте data, отображаем сообщение об ошибке в баннере
                $('#messageBanner').removeClass('progress').addClass('error').css({ 'background-color': '#ffe4e4', 'opacity': 1 }).fadeIn();
                $('.messageText').addClass('error').html('<span class="messageIcon" style="background-image: url(/img/red-cross.png)"></span>' + data['error']);
            } else {
                console.log('Unexpected response:', response);
            }
            setTimeout(function () {
                hideBanner();
            }, 5000); // задержка скрытия баннера после 5 секунд
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
            $('#messageBanner').removeClass('progress').addClass('error').css({ 'background-color': '#ffe4e4', 'opacity': 1 }).fadeIn();
            $('.messageText').addClass('error').html('<span class="messageIcon" style="background-image: url(/img/red-cross.png)"></span>Ошибка сохранения. Извините за неудобства.');
            setTimeout(function () {
                hideBanner();
            }, 5000);
            console.log(textStatus + ': ' + errorThrown);
        });
}
function hideBanner(delay = 0) {
    setTimeout(function () {
        $('#messageBanner').removeClass('show');
        $('#messageBanner').addClass('hide');

        setTimeout(function () {
            $('#messageBanner').removeClass('hide');
            $('#messageBanner').fadeOut(1000, function () {
                $('.messageText').html(''); // Очищаем текст внутри баннера
            });
        }, 500);
    }, delay);
}
