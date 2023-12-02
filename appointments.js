var maxRowId = 1; // Глобальная переменная для хранения максимального значения идентификатора строки

$(document).ready(function() {
  $('#addButton').click(function() {
    addRow();
  });
});

$(function() {
  var eventTable = $('#eventTable');
  
  $('#snils').on('input', function() {
    var snils = $(this).val();
    
    $.post('get_appointments.php', { snils: snils }, function(response) {
      var data = JSON.parse(response);

      // eventTable.empty();
      
      for (var i = 1; i <= Object.keys(data).length; i++) {
        var eventstart = data['eventstart' + i];
        var event = data['event' + i];
        var eventdoc = data['eventdoc' + i];
        
        if (eventstart && event && eventdoc) {
          var row = `<tr id="eventRow${i}">
            <td><input type="date" name='eventstart${i}' id='eventstart${i}' value="${eventstart}"></td>
            <td id="event${i}aCell"><input type="text" name='event${i}' id='event${i}' list="evento" style="width: 500px;" value="${event}"></td>
            <td><input type="text" name='eventdoc${i}' id='eventdoc${i}' value="${eventdoc}"></td>
          </tr>`;
          
          eventTable.append(row);

          // Обновление максимального значения идентификатора строки
          if (i > maxRowId) {
            maxRowId = i;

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
      console.log("Form data loaded");
          }
        }
      }
    });
  });
});

function addRow() {
  console.log("addRow called");
  var table = $('#eventTable');
  var rowCount = maxRowId + 1;
  var row = `<tr id="eventRow${rowCount}">
    <td><input type="date" name='eventstart${rowCount}' id='eventstart${rowCount}'></td>
    <td id='event${rowCount}aCell'><input type="text" name='event${rowCount}' id='event${rowCount}' list="evento" style="width: 500px;"></td>
    <td><input type="text" name='eventdoc${rowCount}' id='eventdoc${rowCount}'></td>
  </tr>`;
  
  table.append(row);
  maxRowId++;
  console.log("addRow success");
}
  $(document).ready(function() {
    $('#snils').on('input', function() {
      var snils = $(this).val();
  
      if (snils.length === 11) {
        $.ajax({
          url: 'experimentalsave.php',
          type: 'POST',
          data: { snils: snils },
          success: function(response) {
            console.log(response); // Обработка ответа от сервера
          },
          error: function(xhr, status, error) {
            console.error(error); // Вывод ошибки
          }
        });
      }
    });
  
    $(document).on('input', 'input', function() {
      var fieldName = $(this).attr('name');
      var fieldValue = $(this).val();
  
      if (fieldName !== '' && fieldValue !== '') {
        $.ajax({
          url: 'experimentalsave.php',
          type: 'POST',
          data: {
             snils: $('#snils').val(),
             fieldName: fieldName,
             fieldValue: fieldValue
          },
          success: function(response) {
             console.log(response); // Обработка ответа от сервера
          },
          error: function(xhr, status, error) {
             console.error(error); // Вывод ошибки
          }
        });
      }
        });
      });

