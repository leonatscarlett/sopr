$(function() {
  $('#snils').on('input', function() {
    var snils = $(this).val();

    $.post('get_appointments.php', {snils: snils}, function(response) {
      var data = JSON.parse(response);

      // Хранение данных о последнем заполненном поле eventN
      var lastEventN = null;

      // Проверяем наличие данных в полях от 1 до 99 и заполняем соответствующие поля на странице
      for (var i = 1; i <= 99; i++) {
        var eventN = 'event' + i;
        var eventdocN = 'eventdoc' + i;
        var eventstartN = 'eventstart' + i;

        // Проверяем наличие данных в поле eventN
        if (data[eventN] !== null) {
          // Запоминаем последнее заполненное поле eventN
          lastEventN = eventN;

          // Заполняем соответствующие поля на странице
          $('#' + eventN).val(data[eventN]);
          $('#' + eventdocN).val(data[eventdocN]);
          $('#' + eventstartN).val(data[eventstartN]);
        }

        // Если последнее заполненное поле было найдено, прекращаем цикл
        if (lastEventN !== null && eventN !== lastEventN) {
          break;
        }
      }
      // Заполнение остальных полей формы значениями из объекта data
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
        });
    });
  });