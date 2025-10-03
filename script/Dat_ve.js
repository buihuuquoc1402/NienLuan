document.addEventListener("DOMContentLoaded", () => {
  const tripTypeRadios = document.querySelectorAll('input[name="trip_type"]');
  const ngayVeGroup = document.getElementById("ngayve-group");

  function toggleNgayVe() {
    const selected = document.querySelector('input[name="trip_type"]:checked').value;
    ngayVeGroup.style.display = selected === "khuhoi" ? "block" : "none";
  }

  tripTypeRadios.forEach(radio => radio.addEventListener("change", toggleNgayVe));
  toggleNgayVe(); // chạy khi load trang

  
});
