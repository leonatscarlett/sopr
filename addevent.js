let rowCount = 2;

/* function addEvent(row) {
  let eventRow = document.getElementById(`eventRow${row}`);
  let eventACell = document.getElementById(`event${row}aCell`);
  let newFieldId = String.fromCharCode(eventACell.cellIndex + 98);
  
  let newCell = document.createElement("td");
  let input = document.createElement("input");
  input.type = "text";
  input.name = `event${row}${newFieldId}[]`;
  newCell.appendChild(input);

  eventRow.insertBefore(newCell, eventACell.nextElementSibling);
} 
Пока не работает.
*/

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
  /* let addButton = document.createElement("button");
  addButton.type = "button";
  addButton.addEventListener("click", function() {addEvent(rowCount);
      });
      addButton.innerText = "Добавить мероприятие";
      buttonCell.appendChild(addButton); */
      row.appendChild(buttonCell);

      table.appendChild(row);

      rowCount++;
  }