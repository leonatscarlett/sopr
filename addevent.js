let rowCount = 2; // starting row count

function getMaximumRowNumber() {
 let maxRowNumber = 0;
 let rows = document.getElementById("eventTable").rows;

 for (let i = 1; i < rows.length; i++) {
   let rowId = rows[i].id;
   let rowNumber = parseInt(rowId.replace("eventRow", ""));

   if (rowNumber > maxRowNumber) {
     maxRowNumber = rowNumber;
   }
 }

 return maxRowNumber;
}

$(function() {
 // calculate maximum row number and set starting row count
 rowCount = getMaximumRowNumber() + 1;

 $('#addButton').click(function() {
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

   // increment current row count for this row only
   rowCount++;
 });
});