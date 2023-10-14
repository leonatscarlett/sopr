let rowCount = 2;

function getMaximumRowNumber() {
  let maxRowNumber = 0;
  let table = document.getElementById("eventTable");

  // Проходим по каждой строке в таблице
  for (let i = 1; i < table.rows.length; i++) {
    let rowId = table.rows[i].id;
    let rowNumber = parseInt(rowId.substring(8)); // Извлекаем номер строки из идентификатора

    if (rowNumber > maxRowNumber) {
      maxRowNumber = rowNumber;
    }
  }

  return maxRowNumber;
}

$(function() {
  rowCount = getMaximumRowNumber() + 1;

  $('#addButton').click(function() {
    let table = document.getElementById("eventTable");
    let row = document.createElement("tr");
    row.id = `eventRow${rowCount}`;
    
    // Создание и добавление ячеек и элементов в строку (аналогично вашему коду)

    table.appendChild(row);

    rowCount++;
  });
});