let rowCount = document.getElementById("eventTable").rows.length;

function addRow() {
  let table = document.getElementById("eventTable");
  let row = document.createElement("tr");
  row.id = `eventRow${rowCount}`;

  let startDateCell = document.createElement("td");
  let startDateInput = document.createElement("input");
  startDateInput.type = "date";
  startDateInput.name = `eventstart${rowCount}`;
  startDateCell.appendChild(startDateInput);
  row.appendChild(startDateCell);

  let eventCell = document.createElement("td");
  eventCell.id = `event${rowCount}aCell`;
  let eventInput = document.createElement("input");
  eventInput.type = "text";
  eventInput.name = `event${rowCount}`;
  eventInput.list = "evento";
  eventInput.style.width = "500px";
  eventCell.appendChild(eventInput);
  row.appendChild(eventCell);

  let eventDocCell = document.createElement("td");
  let eventDocInput = document.createElement("input");
  eventDocInput.type = "text";
  eventDocInput.name = `eventdoc${rowCount}`;
  eventDocCell.appendChild(eventDocInput);
  row.appendChild(eventDocCell);

  let buttonCell = document.createElement("td");
  row.appendChild(buttonCell);

  table.appendChild(row);

  rowCount++;
}