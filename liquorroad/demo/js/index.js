// function showGreetingPopup() {
//     const now = new Date();
//     const hours = now.getHours();
//     let greeting = "";

//     if (hours < 12) {
//         greeting = "Good Morning";
//     } else if (hours >= 12 && hours < 17) {
//         greeting = "Good Afternoon";
//     } else {
//         greeting = "Good Evening";
//     }

//     document.getElementById('greeting-title').innerText = greeting;


//     document.body.classList.add('popup-active');
// }


// function closePopup() {
//     document.body.classList.remove('popup-active');
// }


// window.onload = function() {
//     setTimeout(showGreetingPopup, 500); 
// }
function movetopage(e){
   if(e.value){
       window.location.href ="./flightConnectionAssign.html"
       
   }
   else{
         window.location.href ="./connection.html"
        
   }
}
let items = ["Apple", "Banana", "Orange", "Pineapple", "Grapes", "Mango", "Strawberry", "Watermelon", "Peach", "Blueberry"];

document.querySelectorAll('.search').forEach(searchInput => {
    searchInput.addEventListener('keyup', (e) => showSuggestions(e.target));
});

function showSuggestions(inputElement) {
    const inputValue = inputElement.value.toLowerCase();
    const suggestionsBox = inputElement.nextElementSibling; // Get the related dropdown div
    suggestionsBox.innerHTML = "";  // Clear the previous suggestions

    if (inputValue) {
        const filteredItems = items.filter(item => item.toLowerCase().includes(inputValue));

        // Display filtered suggestions
        filteredItems.forEach(item => {
            const suggestion = document.createElement("div");
            // suggestion.dataset.bsToggle = "modal";
            // suggestion.dataset.bsTarget = "#exampleModal1";
          
            suggestion.classList.add("suggestion-item");
            suggestion.textContent = item;
            suggestion.onclick = () => {
                inputElement.value = item;
                suggestionsBox.innerHTML = ""; // Clear suggestions after selecting
            };
            suggestionsBox.appendChild(suggestion);
        });

        // Show "Add" button if the input does not match any item in the list
        if (!filteredItems.length) {
            const addButton = document.createElement("div");
            addButton.classList.add("suggestion-item", "add-item");
            addButton.dataset.bsToggle = "modal";
            addButton.dataset.bsTarget = "#exampleModal1";
            addButton.innerHTML = `Add "<strong >${inputValue}</strong>"`;
          
           
            // addButton.onclick = () => {
            //     addItem(inputValue, inputElement);
            // };
            suggestionsBox.appendChild(addButton);
        }
    }
}

// function addItem(newItem, inputElement) {
//     if (newItem && !items.includes(newItem)) {
//         items.push(newItem);  // Add the new item to the items array
//         inputElement.value = "";  // Clear the input field
//         alert(`"${newItem}" added to the list!`);
//     } else if (items.includes(newItem)) {
//         alert(`"${newItem}" is already in the list.`);
//     } else {
//         alert("Please enter a valid item.");
//     }
// }
// Sidebar toggle
// Sidebar toggle
const toggleBtn = document.getElementById('toggleBtn');
const sidebar = document.getElementById('sidebar');

// toggleBtn.addEventListener('click', () => {
//     sidebar.classList.toggle('active');
// });

// Tab switching functionality
const tabLinks = document.querySelectorAll('.tab-link');
const tabContents = document.querySelectorAll('.tab-content');

tabLinks.forEach(tab => {
    tab.addEventListener('click', () => {
        tabLinks.forEach(link => link.classList.remove('active'));
        tab.classList.add('active');

        tabContents.forEach(content => content.classList.remove('active'));
        document.getElementById(tab.getAttribute('data-tab')).classList.add('active');
    });
});

// Preview form updates
const previewForm = document.getElementById('previewForm');
const formWidthInput = document.getElementById('formWidth');
const labelAlignmentInput = document.getElementById('labelAlignment');
const fontSizeInput = document.getElementById('fontSize');
const fontColorInput = document.getElementById('fontColor');
const formColorInput = document.getElementById('formColor');
const toggleLabels = document.getElementById('toggleLabels');
const inputType = document.getElementById('inputType');

// Update preview on input changes
// formWidthInput.addEventListener('input', () => {
//     previewForm.style.width = formWidthInput.value + 'px';
// });

// labelAlignmentInput.addEventListener('change', () => {
//     document.querySelectorAll('.preview-label').forEach(label => {
//         label.style.textAlign = labelAlignmentInput.value;
//     });
// });

// fontSizeInput.addEventListener('input', () => {
//     document.querySelectorAll('.preview-label').forEach(label => {
//         label.style.fontSize = fontSizeInput.value + 'px';
//     });
// });

// fontColorInput.addEventListener('input', () => {
//     document.querySelectorAll('.preview-label').forEach(label => {
//         label.style.color = fontColorInput.value;
//     });
// });

// formColorInput.addEventListener('input', () => {
//     previewForm.style.backgroundColor = formColorInput.value;
// });

// Toggle label visibility
// toggleLabels.addEventListener('change', () => {
//     const labels = document.querySelectorAll('.preview-label');
//     labels.forEach(label => {
//         label.style.display = toggleLabels.checked ? 'inline-block' : 'none';
//     });
// });

// Change input type
// inputType.addEventListener('change', () => {
//     const inputs = document.querySelectorAll('.form-input');
//     inputs.forEach(input => {
//         input.type = inputType.value;
//     });
// });





