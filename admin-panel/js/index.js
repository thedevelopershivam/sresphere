document.getElementById("copy_code").addEventListener("click", (e) => {
  let codeHTML = document.getElementById("code"); // Get the full HTML content
   codeHTML = codeHTML.innerHTML; // Get the full HTML content

   e.target.innerText = "Code Copied";
  // Use clipboard API to copy HTML content
  navigator.clipboard.writeText(codeHTML);
});

document.getElementById("copy_code2").addEventListener("click", (e) => {
  let codeHTML = document.getElementById("code2"); // Get the full HTML content
   codeHTML = codeHTML.innerHTML; // Get the full HTML content

   e.target.innerText = "Code Copied";
  // Use clipboard API to copy HTML content
  navigator.clipboard.writeText(codeHTML);
});