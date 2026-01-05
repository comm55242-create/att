<?php
session_start();
if(!isset($_SESSION['username'])){
    header('location:login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Biometric Attendance</title>
    <link id="bs-css" href="../css/jqD.css" rel="stylesheet">
    <link rel='stylesheet' href='../css/font-awesome/css/font-awesome.min.css'>
<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
}

/* Navigation */
.navbar {
    background: #000;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-brand {
    color: #fff;
    font-size: 18px;
    font-weight: 600;
    padding: 15px 0;
}

.nav-links {
    display: flex;
}

.nav-links a {
    color: #aaa;
    text-decoration: none;
    padding: 15px 20px;
    font-size: 14px;
    transition: all 0.3s;
    border-bottom: 3px solid transparent;
}

.nav-links a:hover {
    color: #fff;
    background: rgba(255,255,255,0.1);
}

.nav-links a.active {
    color: #fff;
    border-bottom-color: #fff;
}

.nav-user {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-name {
    color: #fff;
    font-size: 14px;
}

.btn-logout {
    background: transparent;
    border: 1px solid #666;
    color: #fff;
    padding: 6px 15px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.3s;
}

.btn-logout:hover {
    background: #333;
    border-color: #999;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px 20px;
}

/* Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.page-title {
    font-size: 24px;
    font-weight: 600;
    color: #333;
}

/* Buttons */
.btn {
    padding: 10px 20px;
    border-radius: 5px;
    border: none;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: #000;
    color: #fff;
}

.btn-primary:hover {
    background: #333;
}

.btn-secondary {
    background: #fff;
    color: #333;
    border: 1px solid #ddd;
}

.btn-secondary:hover {
    background: #f5f5f5;
}

.btn-danger {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

.btn-danger:hover {
    background: #ffcdd2;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

/* Cards */
.card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    margin-bottom: 25px;
    overflow: hidden;
}

.card-header {
    background: #fafafa;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #333;
}

.card-body {
    padding: 20px;
}

/* Form */
.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
    font-weight: 600;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #000;
}

/* Add Form (Collapsible) */
.add-form-container {
    display: none;
    margin-bottom: 25px;
}

.add-form-container.show {
    display: block;
}

/* Table */
#table {
    width: 100%;
    border-collapse: collapse;
}

#table thead th {
    background: #fafafa;
    padding: 12px 15px;
    text-align: left;
    font-size: 12px;
    text-transform: uppercase;
    color: #666;
    font-weight: 600;
    border-bottom: 2px solid #eee;
}

#table tbody td {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
    color: #444;
}

#table tbody tr:hover {
    background: #fafafa;
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    margin: 15px;
    color: #666;
}

/* Status Badges */
.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-success {
    background: #e8f5e9;
    color: #2e7d32;
}

.badge-danger {
    background: #ffebee;
    color: #c62828;
}

/* Actions */
.action-btns {
    display: flex;
    gap: 8px;
}

/* Modal */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: #fff;
    border-radius: 8px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    color: #999;
    font-size: 20px;
    cursor: pointer;
}

.modal-close:hover {
    color: #333;
}

.modal-body {
    padding: 20px;
}
</style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar">
    <div class="nav-brand">Biometric Admin</div>
    
    <div class="nav-links">
        <a href="index.php" class="active"><i class="fa fa-birthday-cake"></i> Birthday Config</a>
        <a href="bioAutoMail.php"><i class="fa fa-envelope"></i> Bio Mails</a>
        <a href="payroll.php"><i class="fa fa-money"></i> Payroll</a>
    </div>
    
    <div class="nav-user">
        <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></span>
        <a href="postfolder/logout.php" class="btn-logout">
            <i class="fa fa-sign-out"></i> Logout
        </a>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="page-header">
        <h2 class="page-title">Birthday Configuration</h2>
        <div>
            <button class="btn btn-secondary" id="expButton">
                <i class="fa fa-download"></i> Export
            </button>
            <button class="btn btn-primary" id="addAUser">
                <i class="fa fa-plus"></i> Add User
            </button>
        </div>
    </div>

    <!-- Add User Form (Collapsible) -->
    <div class="add-form-container" id="addFormContainer">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-user-plus"></i> Add New User</h3>
            </div>
            <div class="card-body">
                <form id='addForm'>
                    <input type='hidden' name='add'>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Mobile</label>
                            <input type="tel" name="mobile" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Y">Active</option>
                                <option value="N">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Day</label>
                            <input type="number" name="day" class="form-control" min="1" max="31" required>
                        </div>
                        <div class="form-group">
                            <label>Month</label>
                            <input type="number" name="month" class="form-control" min="1" max="12" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-check"></i> Add User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-body" style="padding: 0;">
            <table id='table'>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Day</th>
                        <th>Month</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                include('../includes/connexion20.php');
                $sql = $connn->query("SELECT * FROM mst_bith_days");
                
                while($sqll = $sql->fetch()){
                ?>
                    <tr>
                        <td class='name'><?= htmlspecialchars($sqll['name']); ?></td>
                        <td class='email'><?= htmlspecialchars($sqll['email']); ?></td>
                        <td class='mobile'><?= htmlspecialchars($sqll['Mobile']); ?></td>
                        <td class='day'><?= htmlspecialchars($sqll['Date']); ?></td>
                        <td class='month'><?= htmlspecialchars($sqll['Month']); ?></td>
                        <td class='status'>
                            <span class="badge <?= $sqll['Status'] == 'Y' ? 'badge-success' : 'badge-danger' ?>">
                                <?= $sqll['Status'] == 'Y' ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class='act'>
                            <div class="action-btns">
                                <button class='btn btn-secondary btn-sm edit'><i class="fa fa-edit"></i></button>
                                <button class='btn btn-danger btn-sm delete'><i class="fa fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="updateModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fa fa-edit"></i> Edit User</h3>
            <button class="modal-close" id="closeModal"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body">
            <form id='updateForm'>
                <input type='hidden' name='update' id='updateHidden'>
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" id="nameInput" class="form-control">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="emailInput" class="form-control">
                </div>
                <div class="form-group">
                    <label>Mobile</label>
                    <input type="tel" name="mobile" id="mobileInput" class="form-control">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Day</label>
                        <input type="number" name="day" id="dayInput" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Month</label>
                        <input type="number" name="month" id="monthInput" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="statusInput" class="form-control">
                        <option value="Y">Active</option>
                        <option value="N">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa fa-save"></i> Update
                </button>
            </form>
        </div>
    </div>
</div>

<script src="../js/jq.js"></script>
<script src="../js/jqD.js"></script>
<script>
$(document).ready(function(){
    var table = $('#table').dataTable({
        "order": [[0, "asc"]],
        "pageLength": 25
    });
});

var affectedTr;

// Toggle add form
$('#addAUser').click(function(){
    $('#addFormContainer').toggleClass('show');
});

// Edit button
$(document).on('click', '.edit', function(){
    affectedTr = $(this).closest('tr');
    
    $('#nameInput').val(affectedTr.find('.name').text());
    $('#emailInput').val(affectedTr.find('.email').text());
    $('#mobileInput').val(affectedTr.find('.mobile').text());
    $('#dayInput').val(affectedTr.find('.day').text());
    $('#monthInput').val(affectedTr.find('.month').text());
    
    var status = affectedTr.find('.status .badge').hasClass('badge-success') ? 'Y' : 'N';
    $('#statusInput').val(status);
    $('#updateHidden').val(affectedTr.find('.name').text());
    
    $('#updateModal').css('display', 'flex');
});

// Delete button
$(document).on('click', '.delete', function(){
    if (!confirm('Are you sure you want to delete this user?')) return;
    
    affectedTr = $(this).closest('tr');
    var name = affectedTr.find('.name').text();

    $.ajax({
        url: 'postfolder/ajaxpost.php?name=' + encodeURIComponent(name),
        type: 'get',
        dataType: 'text',
        success: function(response){
            if(response.trim() == 'ok'){
                affectedTr.fadeOut(300, function(){ $(this).remove(); });
            }
        }
    });
});

// Close modal
$('#closeModal, #updateModal').click(function(e){
    if (e.target === this) {
        $('#updateModal').hide();
        affectedTr = null;
    }
});

$('.modal-content').click(function(e){
    e.stopPropagation();
});

// Add form submit
$('#addForm').submit(function(e){
    e.preventDefault();
    var data = $(this).serialize();

    $.ajax({
        url: 'postfolder/ajaxpost.php',
        type: 'post',
        data: data,
        dataType: 'text',
        success: function(response){
            if(response.trim() == 'ok'){
                location.reload();
            }
        }
    });
});

// Update form submit
$('#updateForm').submit(function(e){
    e.preventDefault();
    var data = $(this).serialize();
    var formData = new FormData(this);

    $.ajax({
        url: 'postfolder/ajaxpost.php',
        type: 'post',
        data: data,
        dataType: 'text',
        success: function(response){
            if(response.trim() == 'ok'){
                affectedTr.find('.name').text(formData.get('name'));
                affectedTr.find('.email').text(formData.get('email'));
                affectedTr.find('.mobile').text(formData.get('mobile'));
                affectedTr.find('.day').text(formData.get('day'));
                affectedTr.find('.month').text(formData.get('month'));
                
                var statusBadge = affectedTr.find('.status .badge');
                if(formData.get('status') == 'Y') {
                    statusBadge.removeClass('badge-danger').addClass('badge-success').text('Active');
                } else {
                    statusBadge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                }
                
                $('#updateModal').hide();
            }
        }
    });
});

// Export
$('#expButton').click(function(){
    location.href = 'postfolder/birthUsersExport.php';
});
</script>

</body>
</html>
