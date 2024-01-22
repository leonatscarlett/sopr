var maxRowId = 0; // Глобальная переменная для хранения максимального значения идентификатора строки
$(document).ready(function() {
  $('#addButton').click(function() {
    addRow();
    function addRow() {
      console.log("addRow called");
      var table = $('#eventTable');
      var rowCount = maxRowId + 1;
      var row = `<tr id="eventRow${rowCount}">
        <td><input type="date" name='eventstart${rowCount}' id='eventstart${rowCount}'></td>
        <td id='event${rowCount}aCell'><input type="text" name='event${rowCount}' id='event${rowCount}' list="evento" style="width: 500px;">
        <datalist id="evento">
                  <option>B01.065.007 Прием (осмотр, консультация) врача-стоматолога первичный</option>
                  <option>B01.065.008 Прием (осмотр, консультация) врача-стоматолога повторный</option>
                  <option>B01.065.001 Прием (осмотр, консультация) врача-стоматолога-терапевта первичный</option>
                  <option>B01.065.002 Прием (осмотр, консультация) врача-стоматолога-терапевта повторный</option>
                  <option>B01.067.001 Прием (осмотр, консультация) врача-стоматолога-хирурга первичный</option>
                  <option>B01.067.002 Прием (осмотр, консультация) врача-стоматолога-хирурга повторный</option>
                  <option>B04.065.005 Диспансерный прием (осмотр, консультация) врача-стоматолога</option>
                  <option>B04.065.001 Диспансерный прием (осмотр, консультация) врача-стоматолога-терапевта</option>
                  <option>A12.07.003 Определение индексов гигиены полости рта</option>
                  <option>A03.07.001 Люминесцентная стоматоскопия</option>
                  <option>A06.07.003 Прицельная внутриротовая контактная рентгенография</option>
                  <option>A06.30.002 Описание и интерпретация рентгенографических изображений</option>
                  <option>A06.07.010 Радиовизиография челюстно-лицевой области</option>
                  <option>A11.07.001 Биопсия слизистой полости рта</option>
                  <option>A11.07.002 Биопсия языка</option>
                  <option>А11.07.005 Биопсия слизистой преддверия полости рта </option>
                  <option>A11.07.007 Биопсия тканей губы</option>
                  <option>A11.07.016 Биопсия слизистой ротоглотки </option>
                  <option>A11.07.020 Биопсия слюнной железы </option>
                  <option>A16.07.082 Сошлифовывание твердых тканей зуба</option>
                  <option>A16.07.025.001 Избирательное полирование зуба</option>
                  <option>A16.07.020.001 Удаление наддесневых и поддесневых зубных отложений в области зуба ручным методом</option>
                  <option>A22.07.002 Ультразвуковое удаление наддесневых и поддесневых зубных отложений</option>
                  <option>A11.07.022 Аппликация лекарственного препарата на слизистую оболочку полости рта</option>
                  <option>A15.07.003 Наложение лечебной повязки при заболеваниях слизистой оболочки полости рта и пародонта в области одной челюсти</option>
                  <option>A25.07.001 Назначение лекарственных препаратов при заболеваниях полости рта и зубов</option>
                  <option>A13.30.007 Обучение гигиене полости рта</option>
                  <option>A25.07.003 Назначение лечебно-оздоровительного режима при заболеваниях полости рта и зубов</option>
                </datalist>
                </td>
        <td><input type="text" name='eventdoc${rowCount}' id='eventdoc${rowCount}' list='eventdocs'></td>
      </tr>`;
      
      table.append(row);
      maxRowId++;
      console.log("addRow success");
    }
  });
});

$(function() {
  $('#snils').on('input', function() {
    var snils = $(this).val();
    updateFormFields(snils);
  });
  $('#appointments input, #appointments select, #complimentarydis').on('input', function() {
    var fieldName = $(this).attr('id');
    var fieldValue = $(this).val();
    saveData(fieldName, fieldValue);
  });
  $('#appointments input, #appointments select').on('switch', function() {
    var fieldName = $(this).attr('id');
    var fieldValue = $(this).val();
    saveData(fieldName, fieldValue);
  });
  $('#eventTable').on('input', 'input[id^="eventstart"], input[id^="event"], input[id^="eventdoc"]', function() {
    var fieldName = $(this).attr('id');
    var fieldValue = $(this).val();
    saveData(fieldName, fieldValue);
  });

  function updateFormFields(snils) {
    $.post('get_appointments.php', { snils: snils }, function(response) {
      var data = JSON.parse(response);
       // Добавьте отладочный вывод
  console.log("data.didi: ", data.identifier);
  console.log("data.phone: ", data.phone);
      // Заполнение остальных полей формы значениями из объекта data
      $('#didi').val(data.identifier);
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
      $('#regsubj').val(data.regsubj);
      $('#regstate').val(data.regstate);
      $('#city').val(data.city);
      $('#county').val(data.county);
      $('#street').val(data.street);
      $('#house').val(data.house);
      $('#flat').val(data.flat);
      $('#lgota').val(data.lgota);
      $('#phone').val(data.phone);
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
      console.log("Form data loaded");
      var eventTable = $('#eventTable');
      eventTable.empty();
// Создание строки заголовка
var headerRow = $('<tr>').css('border', '1px solid black');

var dateHeader = $('<th>').text('Дата').appendTo(headerRow);
var eventHeader = $('<th>').text('Мероприятие').appendTo(headerRow);
var doctorHeader = $('<th>').text('Доктор').appendTo(headerRow);

// Вставка строки заголовка перед таблицей
eventTable.prepend(headerRow);

for (var i = 1; i <= Object.keys(data).length; i++) {
  var eventstart = data['eventstart' + i];
  var event = data['event' + i];
  var eventdoc = data['eventdoc' + i];

  if (eventstart && event && eventdoc) {
    var row = `<tr id="eventRow${i}" style="border-right:1px solid black;border-bottom:1px solid black;">
      <td style="border-right:1px solid black;border-bottom:1px solid black; border-left:1px solid black;"><input type="date" name='eventstart${i}' id='eventstart${i}' value="${eventstart}"></td>
      <td id="event${i}aCell" style="border-right:1px solid black;border-bottom:1px solid black;"><input type="text" name='event${i}' id='event${i}' list="evento" style="width: 500px;" value="${event}"></td>
      <td style="border-right:1px solid black;border-bottom:1px solid black;"><input type="text" name='eventdoc${i}' id='eventdoc${i}' list='eventdocs' value="${eventdoc}"></td>
    </tr>`;
    eventTable.append($(row));
    // Обновление максимального значения идентификатора строки
    if (i > maxRowId) {
      maxRowId = i;
    }
  }
}
    });
  }
  
 // $('#appointments input, #appointments select, ').on('input', function() {
   // var fieldName = $(this).attr('id');
   // var fieldValue = $(this).val();
   // saveData(fieldName, fieldValue);
   // });
   // function showBanner() {
   // $('#messageBanner').addClass('show');
   // setTimeout(function() { // ждем выполнения анимации
   // hideBanner();
   // }, 5000); // скрываем баннер после 5 секунд
   // } 
    
    function saveData(fieldName, fieldValue) {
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
    $.post('save.php', {snils: snils, fieldName: fieldName, fieldValue: fieldValue})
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
    });
