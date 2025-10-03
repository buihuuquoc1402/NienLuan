const trainData = {
  "12-08-2025": [
    {
      code: "SE12",
      available: 12,
      departTime: "16:05",
      arriveTime: "10:25",
      duration: "18h20p",
      price: "951.000 đ"
    },
    {
      code: "SE8",
      available: 142,
      departTime: "23:20",
      arriveTime: "16:10",
      duration: "16h50p",
      price: "650.000 đ"
    }
  ],
  "13-08-2025": [
    {
      code: "SE20",
      available: 30,
      departTime: "17:00",
      arriveTime: "12:00",
      duration: "19h00p",
      price: "850.000 đ"
    }
  ],
  "14-08-2025": [],
  "15-08-2025": [
    {
      code: "SE5",
      available: 90,
      departTime: "15:10",
      arriveTime: "09:30",
      duration: "18h20p",
      price: "780.000 đ"
    }
  ]
};

const weekdays = ['Chủ Nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];

const today = new Date("2025-08-12");
const datePicker = document.getElementById("date-picker");
const trainList = document.getElementById("train-list");
const currentDateText = document.getElementById("current-date");

function formatDate(date) {
  const d = String(date.getDate()).padStart(2, '0');
  const m = String(date.getMonth() + 1).padStart(2, '0');
  const y = date.getFullYear();
  return `${d}-${m}-${y}`;
}

function renderDates() {
  for (let i = 0; i < 7; i++) {
    const date = new Date(today);
    date.setDate(today.getDate() + i);
    const dateStr = formatDate(date);
    const dayOfWeek = weekdays[date.getDay()];

    const btn = document.createElement("button");
    btn.innerHTML = `${dateStr}<br/>${dayOfWeek}`;
    btn.dataset.date = dateStr;

    if (i === 0) btn.classList.add("active");

    btn.addEventListener("click", () => {
      document.querySelectorAll(".date-picker button").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      currentDateText.innerHTML = `Ngày đi: <strong>${dateStr}</strong>`;
      renderTrains(dateStr);
    });

    datePicker.appendChild(btn);
  }
}

function renderTrains(dateStr) {
  trainList.innerHTML = "";

  const trains = trainData[dateStr] || [];

  if (trains.length === 0) {
    trainList.innerHTML = "<p>Không có chuyến tàu nào.</p>";
    return;
  }

  trains.forEach(train => {
    const div = document.createElement("div");
    div.className = "train-option";

    div.innerHTML = `
      <div class="train-details">
        <div class="train-code"><strong>Tàu ${train.code}</strong></div>
        <div class="availability">Còn ${train.available} chỗ</div>
        <div class="time-info">
          Ga Đà Nẵng: ${train.departTime} | ${dateStr}<br/>
          Ga Hà Nội: ${train.arriveTime} | ${dateStr}<br/>
          Thời gian: ${train.duration}
        </div>
      </div>
      <div class="price-book">
        <div class="price">Từ ${train.price}</div>
        <button class="book-btn">Chọn chỗ</button>
      </div>
    `;
    
     div.querySelector(".book-btn").addEventListener("click", () => {
      window.location.href = "chonvitri.html";
    });
    
    trainList.appendChild(div);
  });
}

// Khởi tạo ban đầu
renderDates();
renderTrains("12-08-2025");
