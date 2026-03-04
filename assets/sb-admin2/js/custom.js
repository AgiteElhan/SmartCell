

<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Animate on scroll
    $('.card').each(function(i) {
        setTimeout(() => {
            $(this).addClass('animated fadeInUp');
        }, i * 100);
    });
    
    // Search highlight
    $('#search').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        
        $('tbody tr').each(function() {
            const rowText = $(this).text().toLowerCase();
            if (rowText.includes(searchTerm) || searchTerm === '') {
                $(this).show().addClass('animated fadeIn');
            } else {
                $(this).hide();
            }
        });
    });
    
    // Confirmation dengan style
    $('.btn-danger').on('click', function(e) {
        const btn = $(this);
        btn.prop('disabled', true);
        setTimeout(() => {
            btn.prop('disabled', false);
        }, 1000);
    });
});
</script>