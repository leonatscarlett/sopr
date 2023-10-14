$(function() {
    $('#snils').on('input', function() {
      var snils = $(this).val();
  
      $.post('get_appointments.php', {snils: snils}, function(response) {
        var data = JSON.parse(response);
  
  //      for (var i = 1; i <= Object.keys(data).length; i++) {
  //        var eventstart = data['eventstart' + i];
    //      var event = data['event' + i];
      //    var eventdoc = data['eventdoc' + i];
  
        //  if (eventstart && event && eventdoc) {
            //var row = document.createElement("tr");
          //  row.id = "eventRow" + i;
  
            // ... Создание полей для таблицы eventTable ...
  
           // $('#eventTable').append(row);
  
            // Заполнение значениями из объекта data
          $('#clinicname').val(data.clinicname);
          $('#diagnosis').val(data.diagnosis);
          $('#icd10').val(data.icd10);
          $('#dateoffilling').val(data.dateoffilling);
          $('#specialtyofdoctor').val(data.specialtyofdoctor);
          $('#doctorname').val(data.doctorname);
          $('#dateofdiagnosis').val(data.dateofdiagnosis);
          $('#primarydiagnosis').val(data.primarydiagnosis);
          $('#typeoffinding').val(data.typeoffinding);
          $('#startdispanser').val(data.startdispanser);
          $('#stopdispanser').val(data.stopdispanser);
          $('#stopreason').val(data.stopreason);
          $('#patientname').val(data.patientname);
          $('#sex').val(data.sex);
          $('#dob').val(data.dob);
          $('#regstate').val(data.regsubj);
          $('#regstate').val(data.regstate);
          $('#city').val(data.city);
          $('#county').val(data.county);
          $('#street').val(data.street);
          $('#house').val(data.house);
          $('#flat').val(data.flat);
          $('#lgota').val(data.lgota);
          $('#appoint1').val(data.appoint1);
          $('#came1').val(data.came1);
          $('#appoint2').val(data.appoint2);
          $('#came2').val(data.came2);
          $('#appoint3').val(data.appoint3);
          $('#came3').val(data.came3);
          $('#appoint4').val(data.appoint4);
          $('#came4').val(data.came4);
          $('#appoint5').val(data.appoint5);
          $('#came5').val(data.came5);
          $('#appoint6').val(data.appoint6);
          $('#came6').val(data.came6);
          $('#appoint7').val(data.appoint7);
          $('#came7').val(data.came7);
          $('#appoint8').val(data.appoint8);
          $('#came8').val(data.came8);
          $('#appoint9').val(data.appoint9);
          $('#came9').val(data.came9);
          $('#appoint10').val(data.appoint10);
          $('#came10').val(data.came10);
          $('#appoint11').val(data.appoint11);
          $('#came11').val(data.came11);
          $('#appoint12').val(data.appoint12);
          $('#came12').val(data.came12);
          $('#appoint13').val(data.appoint13);
          $('#came13').val(data.came13);
          $('#appoint14').val(data.appoint14);
          $('#came14').val(data.came14);
          $('#diagchdate1').val(data.diagchdate1);
          $('#diagchform1').val(data.diagchform1);
          $('#diagchicd1').val(data.diagchicd1);
          $('#diagchdoctor1').val(data.diagchdoctor1);
          $('#diagchdate2').val(data.diagchdate2);
          $('#diagchform2').val(data.diagchform2);
          $('#diagchicd2').val(data.diagchicd2);
          $('#diagchdoctor2').val(data.diagchdoctor2);
          $('#diagchdate3').val(data.diagchdate3);
          $('#diagchform3').val(data.diagchform3);
          $('#diagchicd3').val(data.diagchicd3);
          $('#diagchdoctor3').val(data.diagchdoctor3);
          $('#complimentarydis').val(data.complimentarydis);
          $('#eventstart' + i).val(eventstart);
          $('#event' + i).val(event);
          $('#eventdoc' + i).val(eventdoc);
        }
        }
      });
    });
  });
      
      $('#appointments input, #appointments select').on('input', function() {
        var fieldName = $(this).attr('id');
        var dateValue = $(this).val();
        saveData(fieldName, dateValue);
      });
    function showBanner() {
      $('#messageBanner').addClass('show');
      setTimeout(function() { // ждем выполнения анимации
        hideBanner();
      }, 5000); // скрываем баннер после 5 секунд
    }
  
    function saveData(fieldName, dateValue) {
      var snils = $('#snils').val();
      if (!snils && fieldName !== 'snils') {
        $('#messageBanner').removeClass('success error').addClass('error').fadeIn();
        $('.messageText').addClass('error').html('<span class="messageIcon" style="background-image: url(/img/red-cross.png)"></span>Пустое значение СНИЛС.');
        setTimeout(function() {
          hideBanner();
        }, 3000);
        return;
      }
      $('#messageBanner').removeClass('success error').addClass('progress');
      $('.messageText').html('');
      $.post('experimentalsave.php', {snils: snils, field: fieldName, value: dateValue})
      .done(function(response) {
        var data = JSON.parse(response);
        if (data.hasOwnProperty('success')) {
          $('#messageBanner').removeClass('progress').addClass('success').css({'background-color': '#e3f5e3', 'opacity': 1}).fadeIn();
          $('.messageText').addClass('success').html('<span class="messageIcon" style="background-image: url(/img/green-check.png)"></span>' + data['success']);
        } else if (data.hasOwnProperty('error')) { // если есть поле "error" в объекте data, отображаем сообщение об ошибке в баннере
          $('#messageBanner').removeClass('progress').addClass('error').css({'background-color': '#ffe4e4', 'opacity': 1}).fadeIn();
          $('.messageText').addClass('error').html('<span class="messageIcon" style="background-image: url(/img/red-cross.png)"></span>' + data['error']);
        } else {
          console.log('Unexpected response:', response);
        }
        setTimeout(function() {
          hideBanner();
        }, 5000); // задержка скрытия баннера после 5 секунд
      })
      .fail(function(jqXHR, textStatus, errorThrown) {
        $('#messageBanner').removeClass('progress').addClass('error').css({'background-color': '#ffe4e4', 'opacity': 1}).fadeIn();
        $('.messageText').addClass('error').html('<span class="messageIcon" style="background-image: url(/img/red-cross.png)"></span>Ошибка сохранения. Извините за неудобства.');
        setTimeout(function() {
          hideBanner();
        }, 5000);
        console.log(textStatus + ': ' + errorThrown);
      });
    }
    function hideBanner(delay = 0) {
      setTimeout(function() {
        $('#messageBanner').removeClass('show');
        $('#messageBanner').addClass('hide');
  
        setTimeout(function() {
          $('#messageBanner').removeClass('hide');
          $('#messageBanner').fadeOut(1000, function() { // увеличиваем время для скрытия баннера до 1 секунды, чтобы увидеть его содержимое
            $('.messageText').html(''); // Очищаем текст внутри баннера
          });
        }, 500);
      }, delay);
    }  