var rowCount = 2; // initialize row count to 2
 
  function addRow() {
    var table = document.getElementById("eventTable");
    var newRow = document.createElement("tr");
    newRow.id = `eventRow${rowCount}`;

    var startDateCell = document.createElement("td");
    var startDateInput = document.createElement("input");
    startDateInput.type = "date";
    startDateInput.name = `eventstart${rowCount}`;
    startDateCell.appendChild(startDateInput);
    newRow.appendChild(startDateCell);

    var eventCell = document.createElement("td");
    eventCell.id = `event${rowCount}aCell`;
    var eventInput = document.createElement("input");
    eventInput.type = "text";
    eventInput.name = `event${rowCount}`;
    eventInput.list = "evento";
    eventInput.style.width = "500px";
    eventCell.appendChild(eventInput);
    newRow.appendChild(eventCell);

    var eventDocCell = document.createElement("td");
    var eventDocInput = document.createElement("input");
    eventDocInput.type = "text";
    eventDocInput.name = `eventdoc${rowCount}`;
    eventDocCell.appendChild(eventDocInput);

newRow.appendChild(eventDocCell);

    table.appendChild(newRow);

    rowCount++;
  }

  document.getElementById("addButton").addEventListener("click", addRow);