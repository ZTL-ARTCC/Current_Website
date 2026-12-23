function updateChecks(isShownCheck) {
  const isActiveCheck = document.getElementById("is_active_check");

  if (!isShownCheck.checked) {
    isActiveCheck.disabled = true;
    isActiveCheck.checked = false;
  } else {
    isActiveCheck.disabled = false;
  }
}

window.updateChecks = updateChecks;
