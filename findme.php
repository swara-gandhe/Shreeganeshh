<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Customer - Ganpati Idols</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Lora', serif;
            background: #f5f0e6;
        }

        /* Navbar */
        .navbar-brand {
            font-family: 'Cinzel', serif;
            font-size: 28px;
            font-weight: bold;
            color: #6b2000 !important;
        }

        .nav-link {
            font-family: 'Cinzel', serif;
            color: #6b2000 !important;
            margin-right: 15px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #b8860b !important;
        }

        /* Search Section */
        .search-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
            border-top: 8px solid #b8860b;
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: #6b2000;
            font-weight: 700;
        }

        label {
            font-weight: 600;
            color: #6b2000;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #c9a36b;
            padding: 10px;
            background: #fff;
        }

        .form-control:focus {
            border-color: #b8860b;
            box-shadow: 0 0 5px rgba(184, 134, 11, 0.4);
        }

        .btn-royal {
            background: #6b2000;
            color: white;
            padding: 10px 30px;
            border-radius: 8px;
            border: none;
            font-family: 'Cinzel', serif;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-royal:hover {
            background: #b8860b;
        }

        /* Result Box */
        .result-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            margin-top: 25px;
            border-left: 8px solid #b8860b;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .info-item {
            font-size: 18px;
            margin-bottom: 10px;
            color: #4a2e13;
        }

        .info-item b {
            color: #6b2000;
        }
        .navbar-toggler {
    border-color: #6b2000;
}
.navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(107,32,0, 1)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}
    </style>
</head>

<body>

<!--header-->
<?php include('header.php')?>

    <!-- SEARCH SECTION -->
    <div class="container my-5">
        <div class="search-box">
            <h2 class="text-center mb-4">Find Customer Details</h2>

            <label>Enter Customer Name</label>
            <input type="text" id="searchName" class="form-control" placeholder="Type customer name...">

            <label>Enter Year</label>
            <input type="text" id="searchYear" class="form-control" placeholder="Type year..."> <!-- CHANGE -->

            <button id="printBtn" class="btn-royal mt-3">Print</button>


        <!-- RESULT BOX -->
        <div class="result-box" id="resultBox" style="display:none;">
            <h3 style="color:#6b2000; font-family:'Cinzel', serif; font-weight:700;">Customer Details</h3>
            <div id="details"></div>
        </div>
    </div>

   <script>
let latestSearch = 0;
const typingInterval = 500;
let typingTimer;

const searchName = document.getElementById("searchName");
const searchYear = document.getElementById("searchYear"); // CHANGE

// --- COMMON FUNCTION TO SHOW RESULTS ---
function showResults(data) {
    const resultBox = document.getElementById("resultBox");
    const details = document.getElementById("details");
    resultBox.style.display = "block";

    // Clear old results
    details.innerHTML = "";

    if (!data || data.status === "not_found") {
    details.innerHTML = "<p class='info-item'>No customer found.</p>";
    resultBox.style.display = "block";
    return;
}


    let html = "";
    data.data.forEach(c => {
        html += `
            <p class="info-item"><b>Name:</b> ${c.name}</p>
            <p class="info-item"><b>City:</b> ${c.city}</p>
            <p class="info-item"><b>Contact:</b> ${c.contact}</p>
            <p class="info-item"><b>Model:</b> ${c.model}</p>
            <p class="info-item"><b>Price:</b> ₹${c.price}</p>
            <p class="info-item"><b>Customization:</b> ${c.custom}</p>
            <p class="info-item"><b>Record_year:</b> ${c.record_year}</p>
            <p class="info-item"><b>Image:</b><br>
    <img src="${c.image}" 
         style="max-width:250px; border-radius:20px; margin-top:20px; border:2px solid #c9a36b;">
</p>
            <hr>
        `;
    });
    details.innerHTML = html;
}

// --- LIVE SEARCH ---
// Listen to both inputs
function liveSearch() { // CHANGE
    clearTimeout(typingTimer);
    const name = searchName.value.trim();
    const year = searchYear.value.trim(); // CHANGE

    if(name === "" || year === "") { // CHANGE
        document.getElementById("resultBox").style.display = "none";
        return;
    }

    const searchId = ++latestSearch;

    typingTimer = setTimeout(() => {
        fetch(`search_customer.php?name=${encodeURIComponent(name)}&year=${encodeURIComponent(year)}`) // CHANGE
        .then(resp => resp.json())
        .then(data => {
            if(searchId !== latestSearch) return;
            showResults(data);
        })
        .catch(err => { alert("Fetch error: " + err); });
    }, typingInterval);
}

searchName.addEventListener("input", liveSearch); // CHANGE
searchYear.addEventListener("input", liveSearch); // CHANGE

const printBtn = document.getElementById("printBtn");

printBtn.addEventListener("click", () => {
  const resultBox = document.getElementById("resultBox");
  const printWindow = window.open('', '', 'height=800,width=900');

  printWindow.document.write('<html><head><title>Customer Details</title>');
  printWindow.document.write('<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">');
  printWindow.document.write('<style>body { font-family: "Lora", serif; padding: 20px; } .info-item { font-size:18px; margin-bottom:10px; } .info-item b { color:#6b2000; } img { max-width:250px; border-radius:20px; margin-top:20px; border:2px solid #c9a36b; }</style>');
  printWindow.document.write('</head><body>');
  printWindow.document.write(resultBox.innerHTML);
  printWindow.document.write('</body></html>');
  printWindow.document.close();

  // Wait for images to load (with timeout fallback)
  function waitForImages(win, timeoutMs = 5000) {
    return new Promise((resolve) => {
      try {
        const imgs = Array.from(win.document.images);
        if (imgs.length === 0) return resolve(true);

        let loaded = 0;
        let finished = false;

        const checkDone = () => {
          if (finished) return;
          if (loaded >= imgs.length) {
            finished = true;
            resolve(true);
          }
        };

        // Attach events and check already-complete images
        imgs.forEach(img => {
          // If image already complete and has content
          if (img.complete && img.naturalWidth !== 0) {
            loaded++;
            checkDone();
          } else {
            // add listeners
            img.addEventListener('load', () => {
              loaded++;
              checkDone();
            }, { once: true });
            img.addEventListener('error', () => {
              // treat error as "loaded" so print still proceeds
              loaded++;
              checkDone();
            }, { once: true });
          }
        });

        // Timeout fallback (so we don't hang forever)
        setTimeout(() => {
          if (!finished) {
            finished = true;
            resolve(false);
          }
        }, timeoutMs);
      } catch (e) {
        // If cross-origin or other error, fallback
        resolve(false);
      }
    });
  }

  waitForImages(printWindow, 4000).then(() => {
    // Print anyway — either all images loaded or we hit timeout
    printWindow.focus();
    printWindow.print();
    printWindow.close();
  });
});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
