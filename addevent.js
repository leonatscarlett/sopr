function addRow() {
  var table = document.getElementById("eventTable");
  var rows = table.getElementsByTagName("tr");

  var maxRowNumber = 0;
  for (var i = 1; i < rows.length; i++) {
    var rowId = rows[i].id;
    var rowNumber = parseInt(rowId.replace("eventRow", ""));
    if (rowNumber > maxRowNumber) {
      maxRowNumber = rowNumber;
    }
  }

  var newRow = document.createElement("tr");
  var newRowCount = maxRowNumber + 1;
  newRow.id = `eventRow${newRowCount}`;

  var startDateCell = document.createElement("td");
  var startDateInput = document.createElement("input");
  startDateInput.type = "date";
  startDateInput.name = `eventstart${newRowCount}`;
  startDateCell.appendChild(startDateInput);
  newRow.appendChild(startDateCell);

  var eventCell = document.createElement("td");
  eventCell.id = `event${newRowCount}aCell`;
  var eventInput = document.createElement("input");
  eventInput.type = "text";
  eventInput.name = `event${newRowCount}`;
  eventInput.list = "evento";
  eventInput.style.width = "500px";
  eventCell.appendChild(eventInput);
  newRow.appendChild(eventCell);

  var eventDocCell = document.createElement("td");
  var eventDocInput = document.createElement("input");
  eventDocInput.type = "text";
  eventDocInput.name = `eventdoc${newRowCount}`;
  eventDocCell.appendChild(eventDocInput);
  newRow.appendChild(eventDocCell);

  table.appendChild(newRow);
}