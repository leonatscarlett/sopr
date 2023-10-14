$(function() {
    var eventTable = $('#eventTable');
  
    $('#snils').on('input', function() {
      var snils = $(this).val();
  
      $.post('get_appointments.php', {snils: snils}, function(response) {
        var data = JSON.parse(response);
  
        // Очистка содержимого таблицы
        eventTable.empty();
  
        // Создание строки таблицы для каждого события
        for (var i = 1; i <= Object.keys(data).length; i++) {
          var eventstart = data['eventstart' + i];
          var event = data['event' + i];
          var eventdoc = data['eventdoc' + i];
  
          if (eventstart && event && eventdoc) {
            var row = `<tr id="eventtRow${i}">
            <td><input type="date" name="eventstart${i}" value="${eventstart}"></td>
            <td><input type="text" name="event${i}" list="evento" style="width: 500px;" value="${event}"><datalist id="evento">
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
          </datalist></td>
            <td><input type="text" name="eventdoc${i}" value="${eventdoc}"></td>
        </tr>`;

            eventTable.append(row);
          }
        }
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