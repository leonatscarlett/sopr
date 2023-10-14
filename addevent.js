let rowCount = document.getElementById("eventTable").rows.length;
let existingRowCount = 1; // Начальное значение для существующих строк (не включая первую строку)

// Пройдемся по существующим строкам (не включая первую строку) и обновим значение existingRowCount
for (let i = 1; i < rowCount; i++) {
  let row = document.getElementById(`eventRow${i}`);
  if (row) {
    existingRowCount++;
  }
}

function addRow() {
  let table = document.getElementById("eventTable");
  let row = document.createElement("tr");
  row.id = `eventRow${existingRowCount + rowCount}`;

  let startDateCell = document.createElement("td");
  let startDateInput = document.createElement("input");
  startDateInput.type = "date";
  startDateInput.name = `eventstart${existingRowCount + rowCount}`;
  startDateCell.appendChild(startDateInput);
  row.appendChild(startDateCell);

  let eventCell = document.createElement("td");
  eventCell.id = `event${existingRowCount + rowCount}aCell`;
  let eventInput = document.createElement("input");
  eventInput.type = "text";
  eventInput.name = `event${existingRowCount + rowCount}`;
  eventInput.list = "evento";
  eventInput.style.width = "500px";
  eventCell.appendChild(eventInput);
  row.appendChild(eventCell);

  let eventDocCell = document.createElement("td");
  let eventDocInput = document.createElement("input");
  eventDocInput.type = "text";
  eventDocInput.name = `eventdoc${existingRowCount + rowCount}`;
  eventDocCell.appendChild(eventDocInput);
  row.appendChild(eventDocCell);

  let buttonCell = document.createElement("td");
  row.appendChild(buttonCell);

  table.appendChild(row);

  rowCount++;
}