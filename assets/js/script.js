$(document).ready(function() {
    loadBusinesses();

    // 1. Initialize Raty for the Input in the Rating Modal
    $('#raty-input').raty({
        path: 'assets/images',
        half: true,
        starOff: 'star-off.png',
        starOn: 'star-on.png',
        starHalf: 'star-half.png',
        click: function(score) {
            $('#score-input-field').val(score);
        }
    });

    // 2. Unified Submission Handler with Validation
    $('#businessForm, #ratingForm').submit(function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serializeArray();

        // Run the validation check
        if (!validateForm(formData)) return; 

        let url;
        if (form.attr('id') === 'businessForm') {
            url = $('#biz_id').val() ? 'ajax/update.php' : 'ajax/add.php';
        } else {
            url = 'ajax/rating.php';
        }

        $.post(url, form.serialize(), function(response) {
            form.closest('.modal').modal('hide');
            loadBusinesses();
            Swal.fire({
                title: 'Success',
                text: 'Information saved successfully!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        });
    });
});

// 3. Validation Logic
function validateForm(formData) {
    const emailObj = formData.find(item => item.name === 'email');
    const phoneObj = formData.find(item => item.name === 'phone');
    
    const email = emailObj ? emailObj.value : "";
    const phone = phoneObj ? phoneObj.value : "";

    // Email validation (@ symbol)
    if (!email.includes('@')) {
        Swal.fire('Invalid Email', 'Email must contain the @ symbol.', 'error');
        return false;
    }

    // Phone validation (10 digits, starts with 6,7,8,9)
    // This regex strictly checks: Starts with 6-9, then exactly 9 more digits
    const phoneRegex = /^[6-9]\d{9}$/;
    if (!phoneRegex.test(phone)) {
        Swal.fire({
            title: 'Invalid Phone',
            text: 'Phone must be 10 digits and start with 6, 7, 8, or 9.',
            icon: 'error'
        });
        return false;
    }

    return true;
}

function loadBusinesses() {
    $.getJSON('ajax/fetch.php', function(data) {
        let rows = '';
        data.forEach(b => {
            rows += `<tr>
                <td>${b.id}</td>
                <td>${b.name}</td>
                <td>${b.address}</td>
                <td>${b.phone}</td>
                <td>${b.email}</td>
                <td><div class="read-only-raty" data-score="${b.avg_rating}" style="cursor:pointer" onclick="openRating(${b.id})"></div></td>
                <td>
                    <button class="btn btn-sm btn-warning" onclick="editBiz(${b.id})">Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteBiz(${b.id})">Delete</button>
                </td>
            </tr>`;
        });
        $('#businessTable').html(rows);

        $('.read-only-raty').raty({
            readOnly: true,
            path: 'assets/images',
            half: true,
            starOff: 'star-off.png',
            starOn: 'star-on.png',
            starHalf: 'star-half.png',
            score: function() { return $(this).attr('data-score'); }
        });
    });
}

function openRating(id) {
    $('#ratingForm')[0].reset();
    $('#rating_biz_id').val(id);
    $('#score-input-field').val(0);
    $('#raty-input').raty('score', 0);
    $('#ratingModal').modal('show');
}

function editBiz(id) {
    $.getJSON('ajax/get_single.php?id=' + id, function(data) {
        $('#biz_id').val(data.id);
        $('#name').val(data.name);
        $('#address').val(data.address);
        $('#phone').val(data.phone);
        $('#email').val(data.email);
        $('#businessModal').modal('show');
    });
}


function validateForm(formData) {
    // Find the values from the serialized array
    const emailObj = formData.find(item => item.name === 'email');
    const phoneObj = formData.find(item => item.name === 'phone');
    
    const email = emailObj ? emailObj.value : "";
    const phone = phoneObj ? phoneObj.value : "";

    // 1. Unified Email Validation Style
    if (!email.includes('@')) {
        Swal.fire({
            title: 'Invalid Email',
            text: 'Please include an "@" in the email address.',
            icon: 'error',
            confirmButtonColor: '#3b82f6',
            customClass: { popup: 'rounded-16' }
        });
        return false;
    }

    // 2. Unified Phone Validation Style
    const phoneRegex = /^[6-9]\d{9}$/;
    if (!phoneRegex.test(phone)) {
        Swal.fire({
            title: 'Invalid Phone',
            text: 'Phone must be 10 digits and start with 6, 7, 8, or 9.',
            icon: 'error',
            confirmButtonColor: '#3b82f6',
            customClass: { popup: 'rounded-16' }
        });
        return false;
    }

    return true;
}
function deleteBiz(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This business listing will be permanently removed.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, keep it',
        reverseButtons: true,
        customClass: { popup: 'rounded-16' }
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('ajax/delete.php', {id: id}, function() {
                loadBusinesses();
                Swal.fire({
                    title: 'Deleted!',
                    text: 'The business has been removed.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        }
    });
}