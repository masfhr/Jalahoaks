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
        selector: "textarea",
        plugins: "link, paste",
        paste_as_text: true,
        toolbar: "copytextformat | undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent ', // Add your custom button name here",
        setup: (editor) => {
            editor.ui.registry.addButton('copytextformat', {
                text: 'Copy Format Isi Laporan', // Text displayed on the button
                tooltip: 'Copy me!', // Optional: Tooltip on hover
                onAction: () => {
                    // Define the action to perform when the button is clicked
                    editor.insertContent('Beredar [VIDEO/PESAN BERANTAI/INFORMASI/FOTO/GAMBAR] di [MEDIA SOSIAL/WHATSAPP/LAMAN] yang menyatakan bahwa');
                }
            });
        }
    });

    let preloaded = [];
    @if (isset($laporan_hoak) && $laporan_hoak->media)
        @php
            $images = json_decode($laporan_hoak->media)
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
