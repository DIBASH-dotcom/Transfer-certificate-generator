<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transfer Certificate Generator</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f6fa; }
.container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
form { background: #fff; padding: 20px; border-radius: 8px; flex: 1 1 400px; min-width: 300px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
form input, form textarea, form select, form button { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc; font-size: 14px; }
form button { width: auto; background: #007bff; color: #fff; border: none; cursor: pointer; }
form button:hover { background: #0056b3; }
#preview { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); white-space: pre-wrap; flex: 1 1 400px; min-width: 300px; }
h2 { text-align: center; width: 100%; }
</style>
</head>
<body>

<h2>Transfer Certificate (TC) Generator</h2>

<div class="container">
  <form id="tcForm">
      <label>Your Full Name:</label>
      <input type="text" id="name" placeholder="Enter your full name" required>

      <label>Roll Number:</label>
      <input type="text" id="roll" placeholder="Enter your roll number" required>

      <label>Class / Grade / Year & Department:</label>
      <input type="text" id="class" placeholder="e.g., Class 12, Science Stream" required>

      <label>Current School/College Name:</label>
      <input type="text" id="current_institution" placeholder="Enter current institution name" required>

      <label>Current Institution Address / City:</label>
      <input type="text" id="current_address" placeholder="Enter current address/city" required>

      <label>New School/College Name:</label>
      <input type="text" id="new_institution" placeholder="Enter new institution name" required>

      <label>Reason for TC:</label>
      <textarea id="reason" rows="3" placeholder="e.g., family relocation, better opportunity" required></textarea>

      <label>Contact Number:</label>
      <input type="text" id="contact" placeholder="Enter contact number">

      <label>Home Address:</label>
      <input type="text" id="home_address" placeholder="Enter your address">

      <label>Calendar Type:</label>
      <select id="calendar" onchange="showDateInput()">
          <option value="AD">AD</option>
          <option value="BS">BS</option>
      </select>

      <div id="date_inputs">
          <div id="ad_input">
              <label>Date (AD):</label>
              <input type="date" id="date_ad" onchange="updatePreview()">
          </div>
          <div id="bs_input" style="display:none;">
              <label>Date (BS):</label>
              <input type="text" id="date_bs" placeholder="YYYY-MM-DD" onchange="updatePreview()">
          </div>
      </div>
  </form>

  <div id="preview">Your Transfer Certificate preview will appear here...</div>
</div>

<script>
const fields = ['name','roll','class','current_institution','current_address','new_institution','reason','contact','home_address'];
const inputs = {};
fields.forEach(f => inputs[f] = document.getElementById(f));

const calendarSelect = document.getElementById('calendar');
const dateAD = document.getElementById('date_ad');
const dateBS = document.getElementById('date_bs');
const adInputDiv = document.getElementById('ad_input');
const bsInputDiv = document.getElementById('bs_input');
const previewDiv = document.getElementById('preview');

function showDateInput() {
    const type = calendarSelect.value;
    adInputDiv.style.display = type === 'AD' ? 'block' : 'none';
    bsInputDiv.style.display = type === 'BS' ? 'block' : 'none';
    updatePreview();
}

function updatePreview() {
    const name = inputs['name'].value || "[Your Full Name]";
    const roll = inputs['roll'].value || "[Roll Number]";
    const classInfo = inputs['class'].value || "[Class/Grade/Year & Department]";
    const currentInst = inputs['current_institution'].value || "[Current School/College]";
    const currentAddr = inputs['current_address'].value || "[City / Address]";
    const newInst = inputs['new_institution'].value || "[New School/College]";
    const reason = inputs['reason'].value || "[Reason]";
    const contact = inputs['contact'].value || "[Contact Number]";
    const homeAddr = inputs['home_address'].value || "[Address]";
    const calendar = calendarSelect.value || "[AD/BS]";
    const date = calendar === 'AD' ? (dateAD.value || new Date().toISOString().split('T')[0])
                                   : (dateBS.value || "[BS Date]");

    previewDiv.innerText = `
To
The Principal,
${currentInst},
${currentAddr}

Date: ${date} (${calendar})

Subject: Request for Transfer Certificate

Respected Sir/Madam,

I am ${name}, a student of ${classInfo} bearing the roll number ${roll}. I am writing this letter to kindly request a Transfer Certificate (TC) as I am seeking admission to ${newInst} due to ${reason}.

I have cleared all dues and returned the library books and other materials issued to me. Therefore, I request you to kindly issue my Transfer Certificate at your earliest convenience so that I can proceed with the admission process at the new institution.

Thanking you for your kind support and guidance throughout my time here.

Yours obediently,
${name}
${classInfo}
Roll Number: ${roll}
Contact Number: ${contact}
Address: ${homeAddr}
    `;
}

// Attach live update
[...fields.map(f=>inputs[f]), calendarSelect, dateAD, dateBS].forEach(el => {
    el.addEventListener('input', updatePreview);
    el.addEventListener('change', updatePreview);
});

// Initialize preview
updatePreview();
</script>

</body>
</html>
