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
        selector: "textarea#penjelasan",
        plugins: "link, paste",
        paste_as_text: true,
        height: 500,
        toolbar: "undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent ', // Add your custom button name here",
    });

    tinymce.init({
        selector: "textarea#kesimpulan",
        plugins: "link, paste",
        paste_as_text: true,
        height: 300,
        toolbar: "undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent ', // Add your custom button name here",
    });

    tinymce.init({
        selector: "textarea#link_jawaban",
        plugins: "link, paste",
        paste_as_text: true,
        height: 300,
        toolbar: "undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent ', // Add your custom button name here",
    });

    let preloaded = [];
    @if (isset($jawaban_klarifikasi_kesimpulan) && $jawaban_klarifikasi_kesimpulan->media)
        @php
            $images = json_decode($jawaban_klarifikasi_kesimpulan->media)
        @endphp
        @if (is_array($images))
            @foreach ($images as $key => $image)
                preloaded.push({id: '{{ $image->filename }}', src: "{{ asset($image->view_image) }}"})
            @endforeach
        @endif
    @endif

    $('.input-images').imageUploader({
        maxFiles: 3,
        imagesInputName: 'file',
        preloaded: preloaded,
        preloadedInputName: 'old_file',
    });
</script>
