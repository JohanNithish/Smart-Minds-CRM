<button onclick="getContacts()">Pick Contacts</button>

<ul id="contactList"></ul> <!-- This is where the contacts will show -->

<script>
async function getContacts() {
  // Check if Contact Picker API is supported
  if (!("contacts" in navigator && "ContactsManager" in window)) {
    alert("Contact Picker API is not supported on this browser.");
    return;
  }

  try {
    const props = ['name', 'tel']; // Request name and phone number
    const opts = { multiple: true }; // Allow multiple contacts
    const contacts = await navigator.contacts.select(props, opts);

    const contactList = document.getElementById("contactList");
    contactList.innerHTML = ""; // Clear previous list

    // Loop through and show each contact
    contacts.forEach(contact => {
      const li = document.createElement("li");
      const name = contact.name ? contact.name[0] : "No Name";
      const tel = contact.tel ? contact.tel[0] : "No Number";
      li.textContent = `${name}: ${tel}`;
      contactList.appendChild(li);
    });

  } catch (error) {
    console.error("Error getting contacts:", error);
  }
}
</script>