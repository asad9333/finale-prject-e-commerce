// Ecommerce Main JS

document.addEventListener('DOMContentLoaded', function() {
    // DataTables init for admin tables
    if (typeof $.fn.DataTable !== 'undefined') {
        $('.datatable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [[ 0, 'desc' ]],
            language: {
                search: 'Search:',
                lengthMenu: 'Show _MENU_ entries'
            }
        });
    }

    // Cart update quantity
    $('.update-qty').on('change', function() {
        let row = $(this).closest('tr');
        let product_id = row.data('product-id');
        let qty = $(this).val();
        updateCartItem(product_id, qty);
    });

    // Confirm delete
    $('.delete-btn').on('click', function(e) {
        if (!confirm('Are you sure? This action cannot be undone.')) {
            e.preventDefault();
        }
    });

    // Image preview upload
    $('#product-image').on('change', function() {
        let file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#image-preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });
});

function updateCartItem(productId, quantity) {
    $.post('cart.php', {
        action: 'update',
        product_id: productId,
        quantity: quantity
    }, function(response) {
        if (response.success) {
            location.reload();
        }
    }, 'json');
}

// AJAX form submit for admin
function submitAdminForm(formId) {
    $(`#${formId}`).on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                alert('Success! Page reloading...');
                location.reload();
            },
            error: function() {
                alert('Error occurred');
            }
        });
    });
}
