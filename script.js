// assets/js/script.js
function validateConfessForm(){
  var isi = document.getElementById('isi').value.trim();
  if(isi.length < 5){
    alert('Isi confess minimal 5 karakter');
    return false;
  }
  return true;
}
