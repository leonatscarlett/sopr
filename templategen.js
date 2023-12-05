function createTemplate() {
    // Копирование текущей страницы и замена полей формы appointments на {{ id_поля }}
    var template = document.documentElement.outerHTML; // Получение копии текущей HTML-страницы
    
    // Замена полей input
    var inputs = document.querySelectorAll('#appointments input');
    inputs.forEach(function(input) {
      var inputId = input.getAttribute('id');
      template = template.replace(new RegExp('<input[^>]*id="' + inputId + '"[^>]*>'), '{{ ' + inputId + ' }}');
    });
  
    // Замена полей select
    var selects = document.querySelectorAll('#appointments select');
    selects.forEach(function(select) {
      var selectId = select.getAttribute('id');
      template = template.replace(new RegExp('<select[^>]*id="' + selectId + '"[^>]*>'), '{{ ' + selectId + ' }}');
    });
  
    // Замена полей date
    var dates = document.querySelectorAll('#appointments input[type="date"]');
    dates.forEach(function(date) {
      var dateId = date.getAttribute('id');
      template = template.replace(new RegExp('<input[^>]*type="date"[^>]*id="' + dateId + '"[^>]*>'), '{{ ' + dateId + ' }}');
    });
  
    // Отправка шаблона на сервер и вызов pdfgenerator.php
    var formInput = document.getElementById("snils").value; // Получение значения поля snils из формы
    var xhr = new XMLHttpRequest();
    
    xhr.onreadystatechange = function() {
      if (xhr.readyState == 4 && xhr.status == 200) {
        console.log("Страница сохранена и процесс генерации PDF запущен!");
      }
    };
    
    xhr.open("POST", "template.html", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.send("template=" + encodeURIComponent(template) + "&snils=" + encodeURIComponent(formInput));
  }
  