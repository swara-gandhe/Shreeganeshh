<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Growth Comparison</title>

    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,700;1,400&family=Cinzel:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Lora', serif;
            background: #f5f0e6;
            
        }

        #yearly-comparison {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
            border-top: 8px solid #b8860b;
        }

        #yearly-comparison h2 {
            font-family: 'Cinzel', serif;
            color: #6b2000;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .year-inputs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .year-inputs label {
            display: flex;
            flex-direction: column;
            font-weight: 600;
            color: #6b2000;
            font-size: 14px;
        }

        .year-inputs input {
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 10px;
            border: 1px solid #c9a36b;
            margin-top: 5px;
            width: 100px;
        }

        .btn-royal {
            background: #6b2000;
            color: white;
            padding: 10px 25px;
            border-radius: 8px;
            border: none;
            font-family: 'Cinzel', serif;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-royal:hover {
            background: #b8860b;
        }

        #comparison-result {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card {
            background: #fff8ef;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .card h3 {
            font-family: 'Cinzel', serif;
            color: #6b2000;
            margin-bottom: 10px;
        }

        .card p {
            margin: 5px 0;
            font-size: 14px;
            color: #333;
        }

        .card ul {
            list-style: none;
            padding-left: 0;
        }

        .card ul li {
            padding: 5px 0;
            border-bottom: 1px solid #f0e1d1;
            font-size: 14px;
            color: #6b2000;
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

    <section id="yearly-comparison">
        <h2>Customer Growth Comparison</h2>

        <div class="year-inputs">
            <label>
                Year 1:
                <input type="number" id="year1" value="2023" min="2000" max="2100">
            </label>
            <label>
                Year 2:
                <input type="number" id="year2" value="2024" min="2000" max="2100">
            </label>
            <button class="btn-royal" id="compare-btn">Compare</button>
        </div>

        <div id="comparison-result">
            <!-- Results will appear here -->
        </div>
    </section>

    <script>
        document.getElementById('compare-btn').addEventListener('click', () => {
    const year1 = document.getElementById('year1').value;
    const year2 = document.getElementById('year2').value;

    fetch(`compare_years.php?year1=${year1}&year2=${year2}`)
    .then(res => res.json())
    .then(data => {
        let html = `
            <div class="card">
                <h3>Total Customers</h3>
                <p>${data.year1}: ${data.totals[data.year1] || 0}</p>
                <p>${data.year2}: ${data.totals[data.year2] || 0}</p>
            </div>
            <div class="card">
                <h3>New Customers in ${data.year2} (${data.new_count})</h3>
                <ul>
        `;

        if(data.new_customers.length === 0){
            html += `<li>No new customers found</li>`;
        } else {
            data.new_customers.forEach(c => {
                html += `<li>${c.name} (${c.contact}) - ${c.city}</li>`;
            });
        }

        html += `</ul></div>`;

        // --- LOST CUSTOMERS ---
        html += `
            <div class="card">
                <h3>Lost Customers from ${data.year1} (${data.lost_count})</h3>
                <ul>
        `;
        if(data.lost_customers.length === 0){
            html += `<li>No customers left</li>`;
        } else {
            data.lost_customers.forEach(c => {
                html += `<li>${c.name} (${c.contact}) - ${c.city}</li>`;
            });
        }
        html += `</ul></div>`;

        // Update the result container
        document.getElementById('comparison-result').innerHTML = html;
    })
    .catch(err => {
        console.error(err);
        document.getElementById('comparison-result').innerHTML = `<p style="color:red;">Error fetching data</p>`;
    });
});

    </script>
<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
