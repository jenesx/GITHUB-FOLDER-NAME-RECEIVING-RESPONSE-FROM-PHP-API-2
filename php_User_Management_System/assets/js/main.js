function showAlert(title, text, icon = 'info') {
  Swal.fire({
    title: title,
    text: text,
    icon: icon,
    confirmButtonColor: '#3085d6',
  });
}

function showToast(message, icon = 'success') {
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: icon,
    title: message,
    showConfirmButton: false,
    timer: 1500
  });
}

function validateFields(fields) {
  for (let key in fields) {
    if (fields[key].trim() === '') {
      showAlert('Error', 'Please fill in all fields.', 'error');
      return false;
    }
  }
  return true;
}
