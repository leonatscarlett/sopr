let rowCount = 2; // initialize row count to 2
 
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
 
 document.addEventListener("click", function(event) {
   if (event.target.matches("#addButton")) {
     let table = document.getElementById("eventTable");
     let newRow = document.createElement("tr");
     newRow.id = `eventRow${rowCount}`;
     
     let startDateCell = document.createElement("td");
     let startDateInput = document.createElement("input");
     startDateInput.type = "date";
     startDateInput.name = `eventstart${rowCount}`;
     startDateCell.appendChild(startDateInput);
     newRow.appendChild(startDateCell);
     
     let eventCell = document.createElement("td");
     eventCell.id = `event${rowCount}aCell`;
     let eventInput = document.createElement("input");
     eventInput.type = "text";
     eventInput.name = `event${rowCount}`;
     eventInput.list = "evento";
     eventInput.style.width = "500px";
     eventCell.appendChild(eventInput);
     newRow.appendChild(eventCell);
     
     let eventDocCell = document.createElement("td");
     let eventDocInput = document.createElement("input");
     eventDocInput.type = "text";
     eventDocInput.name = `eventdoc${rowCount}`;
     eventDocCell.appendChild(eventDocInput);
     newRow.appendChild(eventDocCell);
     
     table.appendChild(newRow);
     
     rowCount++;
   }
 });