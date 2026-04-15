<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Business Listing System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
/* ================= GLOBAL STYLES ================= */
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    font-family: 'Inter', sans-serif;
    color: #334155;
    min-height: 100vh;
    padding-bottom: 50px;
}

.container {
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    margin-top: 50px;
}

h3 {
    font-weight: 600;
    color: #1e293b;
    letter-spacing: -0.5px;
}

/* ================= TABLE DESIGN ================= */
.table {
    border-collapse: separate;
    border-spacing: 0 8px;
    margin-top: 20px;
}

.table thead th {
    border: none;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 1px;
    color: #64748b;
    padding: 15px;
}

table tbody tr {
    background-color: #ffffff;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
}

table tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    background-color: #f8fafc !important;
}

table td {
    border: none !important;
    padding: 18px 15px !important;
    vertical-align: middle !important;
    font-size: 14px;
}

/* ================= RATING STARS ================= */
.read-only-raty {
    white-space: nowrap;
    cursor: pointer;
}

.read-only-raty img {
    width: 20px;
    margin-right: 2px;
    transition: transform 0.2s;
}

.read-only-raty:hover img {
    transform: scale(1.1);
}

/* ================= BUTTONS ================= */
.btn {
    border-radius: 8px;
    font-weight: 500;
    padding: 8px 16px;
    transition: all 0.3s;
}

/* ADD BUSINESS BUTTON */
.btn-primary {
    background: linear-gradient(45deg, #3b82f6, #2563eb);
    border: none;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
}

/* EDIT BUTTON */
.btn-warning {
    background: #fef3c7;
    color: #d97706;
    border: 1px solid #fcd34d;
}

.btn-warning:hover {
    background: #fcd34d;
    color: #92400e;
    border-color: #fbbf24;
}

/* DELETE BUTTON */
.btn-danger {
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.btn-danger:hover {
    background: #fecaca;
    color: #991b1b;
    border-color: #fca5a5;
}

/* SAVE/SUBMIT BUTTONS IN MODAL */
.btn-success {
    background: #10b981;
    border: none;
}

/* ================= MODAL STYLING ================= */
.modal-content {
    border: none;
    border-radius: 16px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-header {
    border-bottom: 1px solid #f1f5f9;
    padding: 20px 25px;
}

.modal-header h5 {
    font-weight: 600;
}

.modal-body {
    padding: 25px;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    padding: 12px;
}

.form-control:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    border-color: #3b82f6;
}

/* Ensure action buttons don't stack weirdly */
td .btn {
    margin: 2px;
    min-width: 80px;
}

/* 1. Make Table Headers Bold and Darker */
table thead th {
    font-weight: 700 !important; /* Extremely bold for headers */
    color: #1e293b !important;
    text-transform: uppercase;
    font-size: 13px;
}

/* 2. Bold the ID Column */
table tbody td:first-child {
    font-weight: 700;
    color: #3b82f6; /* Subtle blue to make ID stand out */
}



/* 4. Bold the rest of the text data slightly */
table tbody td {
    font-weight: 500; /* Medium bold for Address, Phone, Email */
}

/* ================= BOLDING DATA FIELDS ================= */
/* Bold Table Headers */
table thead th {
    font-weight: 700 !important;
    color: #0f172a !important; 
    text-transform: uppercase;
    font-size: 13px;
}

/* Bold the ID (Column 1) */
table tbody td:nth-child(1) {
    font-weight: 700;
    color: #3b82f6; 
}

/* Bold the Name (Column 2) */
table tbody td:nth-child(2) {
    font-weight: 700;
    color: #1e293b;
    font-size: 15px;
}

/* Bold Address, Phone, Email (Columns 3, 4, 5) */
table tbody td:nth-child(3),
table tbody td:nth-child(4),
table tbody td:nth-child(5) {
    font-weight: 600;
    color: #334155;
}

/* Bold the Avg Rating Column Header (Column 6) */
table thead th:nth-child(6) {
    font-weight: 800;
}

/* ================= MODAL & POPUP EXTRAS ================= */
.rounded-16 {
    border-radius: 16px !important;
}

/* Style for the SweetAlert title */
.swal2-title {
    font-family: 'Inter', sans-serif !important;
    font-weight: 600 !important;
}

</style>
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Business Listings</h3>
        <button class="btn btn-primary" onclick="$('#businessForm')[0].reset(); $('#biz_id').val(''); $('#businessModal').modal('show');">
            + Add Business
        </button>
</div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Avg Rating</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="businessTable"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="businessModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="businessForm" class="modal-content">
            <div class="modal-header"><h5>Business Details</h5></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="biz_id">
                <div class="form-group"><label>Name</label><input type="text" name="name" id="name" class="form-control" placeholder="Enter business name" required></div>
                <div class="form-group"><label>Address</label><textarea name="address" id="address" class="form-control" placeholder="Enter full address" required></textarea></div>
                <div class="form-group"><label>Phone</label><input type="text" name="phone" id="phone" class="form-control" placeholder="Contact number" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" id="email" class="form-control" placeholder="Email address" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Save Business</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="ratingModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="ratingForm" class="modal-content">
            <div class="modal-header"><h5>Submit Rating</h5></div>
            <div class="modal-body">
                <input type="hidden" name="business_id" id="rating_biz_id">
                <input type="hidden" name="rating" id="score-input-field">

                <div class="form-group"><label>Your Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>Your Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="form-group"><label>Your Phone</label><input type="text" name="phone" class="form-control" required></div>
                <div class="form-group text-center">
                    <label class="d-block">Rating (Click Stars)</label>
                    <div id="raty-input" class="mt-2"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit Rating</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/raty/2.9.0/jquery.raty.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>