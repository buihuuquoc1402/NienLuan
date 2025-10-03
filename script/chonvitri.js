const coachData = {
  "Toa 1: Ngồi mềm chất lượng cao": {
    soldSeats: [23, 30, 34]
  },
  "Toa 2: Ngồi mềm chất lượng cao": {
    soldSeats: [11, 12]
  },
  "Toa 3: Giường nằm khoang 6 điều hòa": {
    soldSeats: [7, 8, 9, 10]
  },
  "Toa 4: Giường nằm khoang 6 điều hòa": {
    soldSeats: [7, 8, 9, 10]
  },
  "Toa 5: Giường nằm khoang 6 điều hòa": {
    soldSeats: [7, 8, 9, 10]
  },
  "Toa 6: Giường nằm khoang 6 điều hòa": {
    soldSeats: [7, 8, 9, 10]
  },
  "Toa 7: Giường nằm khoang 6 điều hòa": {
    soldSeats: [7, 8, 9, 10]
  },
  "Toa 8: Giường nằm khoang 6 điều hòa": {
    soldSeats: [7, 8, 9, 10]
  },
  "Toa 9: Giường nằm khoang 6 điều hòa": {
    soldSeats: [7, 8, 9, 10]
  }
};

const coachListEl = document.getElementById("coach-list");
const seatGrid = document.getElementById("seat-grid");
const coachTitle = document.getElementById("coach-title");
const selectedSeatSpan = document.getElementById("selected-seat");
const bookBtn = document.getElementById("bookBtn");

let selectedSeat = null;
let selectedCoach = null;
const seatPrices = {};
for (let i = 1; i <= 60; i++) seatPrices[i] = 731000;

// Render danh sách toa
function renderCoachTabs() {
  Object.keys(coachData).forEach((coachName, index) => {
    const btn = document.createElement("button");
    btn.className = "coach-btn";
    if (index === 0) {
      btn.classList.add("active");
      selectedCoach = coachName;
    }
    btn.innerText = coachName;
    btn.addEventListener("click", () => {
      document.querySelectorAll(".coach-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      selectedCoach = coachName;
      selectedSeat = null;
      selectedSeatSpan.innerText = "Chưa chọn";
      renderSeats(coachName);
    });
    coachListEl.appendChild(btn);
  });
}

// Render ghế trong toa
function renderSeats(coachName) {
  seatGrid.innerHTML = "";
  coachTitle.innerText = coachName;

  const soldSeats = coachData[coachName].soldSeats;

  for (let i = 1; i <= 40; i++) {
    const seat = document.createElement("div");
    seat.className = "seat";
    seat.dataset.seatNumber = i;

    if (soldSeats.includes(i)) {
      seat.classList.add("sold");
      seat.innerHTML = `${i}<span>đã bán</span>`;
    } else {
      seat.innerHTML = `${i}<span>${(seatPrices[i] / 1000).toFixed(0)}k</span>`;
      seat.addEventListener("click", () => selectSeat(seat, i));
    }

    seatGrid.appendChild(seat);
  }
}

function selectSeat(seatEl, seatNumber) {
  // Bỏ chọn cũ nếu có
  if (selectedSeat && selectedSeat !== seatEl) {
    selectedSeat.classList.remove("selected");
  }

  // Chọn / bỏ chọn
  if (seatEl.classList.contains("selected")) {
    seatEl.classList.remove("selected");
    selectedSeat = null;
    selectedSeatSpan.innerText = "Chưa chọn";
  } else {
    seatEl.classList.add("selected");
    selectedSeat = seatEl;
    selectedSeatSpan.innerText = `Ghế ${seatNumber} - ${(seatPrices[seatNumber] / 1000).toFixed(0)}K`;
  }
}

bookBtn.addEventListener("click", () => {
  if (!selectedSeat) {
    alert("Vui lòng chọn ghế trước khi đặt vé.");
    return;
  }

  const seatNumber = selectedSeat.dataset.seatNumber;
  const price = seatPrices[seatNumber];
  alert(`Đặt vé thành công!\nToa: ${selectedCoach}\nGhế: ${seatNumber}\nGiá: ${price.toLocaleString()} đ`);
});

// Khởi tạo
renderCoachTabs();
renderSeats(selectedCoach);
