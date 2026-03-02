<?php
include 'config.php'; // DB connection

// Get selected month/year, default current
$monthYear = $_GET['month_year'] ?? date('Y-m');
list($year, $month) = explode('-', $monthYear);

// Get number of days in month
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

// Fetch all workers
$workers = $conn->query("SELECT * FROM workers ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Worker Attendance Sheet</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">
    
 <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Lora', serif;
    background: #f5f0e6;
    margin: 0;
    padding: 20px;
}

h2 {
    font-family: 'Cinzel', serif;
    color: #6b2000;
    margin-bottom: 20px;
    font-weight: 700;
    text-align: center;
}

.form-section {
    background: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0,0,0,0.1);
    border-top: 8px solid #b8860b;
    margin-bottom: 20px;
}

.form-label {
    font-weight: 600;
    color: #6b2000;
    display: block;
    margin-bottom: 5px;
}

.form-control {
    width: 100%;
    border-radius: 10px;
    border: 1px solid #c9a36b;
    padding: 8px;
    margin-bottom: 15px;
}

.btn-royal {
    background: #6b2000;
    color: white;
    padding: 10px 30px;
    border-radius: 8px;
    border: none;
    font-family: 'Cinzel', serif;
    transition: 0.3s;
    cursor: pointer;
}

.btn-royal:hover {
    background: #b8860b;
}

table {
    border-collapse: collapse;
    width: 100%;
    overflow-x: auto;
    display: block;
}

th, td {
    border: 1px solid #c9a36b;
    padding: 8px;
    text-align: center;
    min-width: 30px;
}

th {
    background-color: #f2e6d9;
    color: #6b2000;
    font-family: 'Cinzel', serif;
    position: sticky;
    top: 0;
    z-index: 1;
}

.present { background-color: #c6efce; cursor:pointer; }
.absent { background-color: #ffc7ce; cursor:pointer; }
.leave  { background-color: #ffeb9c; cursor:pointer; }
.blank  { background-color: #fff8ef; cursor:pointer; }

@media (max-width: 768px) {
    table { font-size: 12px; }
    th, td { padding: 6px; }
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
/* PRINT MODE */
@media print {

    /* Hide unwanted elements */
    .navbar,
    .form-section:first-of-type,
    form,
    .no-print {
        display: none !important;
    }

    body {
        background: #fff;
        padding: 0;
    }

    table {
        width: 100%;
        display: table;
        font-size: 11px;
    }

    th {
        background: #ddd !important;
        color: #000 !important;
    }

    td {
        padding: 4px;
    }

    /* Prevent page break inside table */
    tr {
        page-break-inside: avoid;
    }
}

</style>
</head>
<body>

<!--header-->
<?php include('header.php')?>

<!-- Add Worker Form -->
<div class="form-section">
    <h2>Add New Worker</h2>
    <form id="addWorkerForm">
        <label class="form-label">Worker Name</label>
        <input type="text" name="name" class="form-control" required autocomplete="off">
        <label class="form-label">Contact</label>
        <input type="text" name="contact" class="form-control" autocomplete="off">
        <button type="submit" class="btn-royal">Add Worker</button>
    </form>
    <div id="workerMessage" style="color:green; margin-top:10px;"></div>
</div>

<!-- Attendance Sheet -->
<div class="form-section">
    <h2>Worker Attendance Sheet - <?= date('F Y', strtotime("$year-$month-01")) ?></h2>
 <button onclick="printPage()" class="btn-royal no-print">Print</button>

    <!-- Month Selector -->
    <form method="get" style="text-align:center; margin-bottom: 20px;">
        <input type="month" name="month_year" 
               value="<?= $year.'-'.str_pad($month,2,'0',STR_PAD_LEFT) ?>" 
               class="form-control">
        <button type="submit" class="btn-royal">View</button>
    </form>

    <table>
        <tr>
            <th>Worker Name</th>
            <?php for($d=1; $d<=$daysInMonth; $d++): ?>
                <th><?= $d ?></th>
            <?php endfor; ?>
            <th>Total P</th>
            <th>Total A</th>
        </tr>

        <?php while($worker = $workers->fetch_assoc()): ?>
        <tr data-worker-id="<?= $worker['id'] ?>">

            <td><?= $worker['name'] ?></td>

            <?php 
            $totalP = 0;
            $totalA = 0;

            for($d=1; $d<=$daysInMonth; $d++):
                $date = "$year-$month-".str_pad($d, 2, '0', STR_PAD_LEFT);

                // Fetch attendance
                $att = $conn->query("SELECT status FROM worker_attendance 
                                     WHERE worker_id=".$worker['id']." 
                                     AND date='$date'");
                
                $status = ($att->num_rows > 0) 
                          ? $att->fetch_assoc()['status'] 
                          : '';

                // Count totals
               if($status == 'Present') $totalP++;
elseif($status == 'Halfday') $totalP += 0.5;
elseif($status == 'Absent') $totalA++;

                // CSS class selection
               if($status == "Present") $class = "present";
else if($status == "Absent") $class = "absent";
else if($status == "Leave") $class = "leave";
else if($status == "Halfday") $class = "halfday";
else $class = "blank";


                // Show only P/A/L
                $short = $status ? substr($status, 0, 1) : "";
            ?>

            <td class="<?= $class ?>"
                data-worker="<?= $worker['id'] ?>"
                data-date="<?= $date ?>"
                contenteditable="true">
                 <?= ($status == "Halfday") ? "H" : ($status ? substr($status,0,1) : '') ?>
            </td>

            <?php endfor; ?>

            <td class="totalP"><b><?= $totalP ?></b></td>
            <td class="totalA"><b><?= $totalA ?></b></td>

        </tr>
        <?php endwhile; ?>
    </table>
</div>


<script>
$(document).ready(function(){

    // Save attendance on blur
    $('td[data-worker]').on('blur', function(){
        let td = $(this);
        let worker_id = td.data('worker');
        let date = td.data('date');
        let value = td.text().trim().toUpperCase();

        // Validate
        if(['P','A','L','H',''].indexOf(value) === -1){
            alert("Invalid! Only P, A, L allowed.");
            td.text('');
            td.removeClass('present absent leave blank').addClass('blank');
            recalcTotals(td.closest('tr'));
            return;
        }

        // Send to backend
        $.post('update_attendance.php', {
            worker_id: worker_id,
            date: date,
            status: value
        }, function(res){

            if(res.success){
                // update class
                td.removeClass("present absent leave halfday blank")
  .addClass(
      value == 'P' ? "present" :
      value == 'A' ? "absent" :
      value == 'L' ? "leave"  :
      value == 'H' ? "halfday" :
      "blank"
  );


                recalcTotals(td.closest('tr'));

            } else {
                alert("Error updating attendance!");
            }

        }, 'json');
    });


    // Add Worker (AJAX)
    $('#addWorkerForm').submit(function(e){
        e.preventDefault();

        $.ajax({
            url: "add_worker.php",
            type: "POST",
            data: new FormData(this),
            contentType: false,
            processData: false,
            dataType: "json",

            success: function(res){
                if(res.success){
                    $('#workerMessage').text("Worker added! Refreshing...");
                    setTimeout(()=> location.reload(), 800);
                } else {
                    $('#workerMessage').text("Error: " + res.msg);
                }
            },

            error: function(xhr){
                console.log(xhr.responseText);
                $('#workerMessage').text("AJAX Error");
            }
        });

    });

});

// Recalculate totals (per row)
function recalcTotals(row){
    let p = 0, a = 0;

    row.find('td[data-worker]').each(function(){
        let v = $(this).text().trim().toUpperCase();

        if(v === "P") p++;
        else if(v === "H") p += 0.5; // Half-day counts as 0.5 present
        else if(v === "A") a++;       // Absent counts as 1
        // Leave and blank ignored
    });

    row.find(".totalP b").text(p);
    row.find(".totalA b").text(a);
}



</script>

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function printPage() {
    window.print();
}
</script>

</body>
</html>
