<script>
    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
        let page = $(this).attr('href');
        $.ajax({
            url: page,
            type: 'GET',
            success: function(response) {
                $('#list').html($(response).find('#list').html());
            }
        });
    });

    $(document).on('change', '.pag-perpage', function(event) {
        event.preventDefault();
        let url = $(this).find('option:selected').data('url');
        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                $('#list').html($(response).find('#list').html());
            }
        });
    });
</script>
