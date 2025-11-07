<script>
    $(".datepickerdefault").datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        orientation: 'bottom',
        endDate: new Date(new Date().setDate(new Date().getDate() + 0))
    });

    $('.timepicker').timepicker({
        minuteStep: 1,
        secondStep: 1,
        showMeridian: false,
    })

    tinymce.init({
        selector: "textarea#isi_literasi",
        height: 600,
        menubar: true,
        plugins: [
            'advlist autolink lists link image charmap print preview anchor',
            'searchreplace visualblocks advcode fullscreen',
            'insertdatetime media table powerpaste hr code'
        ],
        toolbar: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image code',
    });

</script>
